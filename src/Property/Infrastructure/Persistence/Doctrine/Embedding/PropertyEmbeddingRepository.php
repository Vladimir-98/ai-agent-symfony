<?php

declare(strict_types=1);

namespace App\Property\Infrastructure\Persistence\Doctrine\Embedding;

use App\Property\Domain\Repository\Embedding\PropertyEmbeddingRepositoryInterface;
use App\Shared\Infrastructure\Doctrine\Repository\Pgvector\VectorLiteral;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

final readonly class PropertyEmbeddingRepository implements PropertyEmbeddingRepositoryInterface
{
    public function __construct(private Connection $connection)
    {
    }

    public function save(int $propertyId, array $embedding, string $contentHash): void
    {
        $this->connection->executeStatement(
            <<<'SQL'
                INSERT INTO property_embedding (
                    property_id,
                    embedding,
                    content_hash,
                    updated_at
                )
                VALUES (
                    :propertyId,
                    CAST(:embedding AS vector),
                    :contentHash,
                    CURRENT_TIMESTAMP
                )
                ON CONFLICT (property_id)
                DO UPDATE SET
                    embedding = EXCLUDED.embedding,
                    content_hash = EXCLUDED.content_hash,
                    updated_at = CURRENT_TIMESTAMP
            SQL,
            [
                'propertyId' => $propertyId,
                'embedding' => VectorLiteral::from($embedding),
                'contentHash' => $contentHash,
            ],
        );
    }

    public function saveBatch(array $items): void
    {
        if ($items === []) return;

        $values = $params = [];
        foreach ($items as $index => $item) {
            $values[] = sprintf(
                '(:propertyId%d, CAST(:embedding%d AS vector), :contentHash%d, CURRENT_TIMESTAMP)',
                $index, $index, $index,
            );

            $params['propertyId' . $index] = $item['propertyId'];
            $params['embedding' . $index] = VectorLiteral::from($item['embedding']);
            $params['contentHash' . $index] = $item['contentHash'];
        }

        $sql = sprintf(
            <<<'SQL'
                    INSERT INTO property_embedding (
                        property_id,
                        embedding,
                        content_hash,
                        updated_at
                    )
                    VALUES %s
                    ON CONFLICT (property_id)
                    DO UPDATE SET
                        embedding = EXCLUDED.embedding,
                        content_hash = EXCLUDED.content_hash,
                        updated_at = CURRENT_TIMESTAMP
                SQL,
            implode(",\n", $values),
        );

        $this->connection->executeStatement($sql, $params);
    }

    public function getContentHash(int $propertyId): ?string
    {
        $result = $this->connection->fetchOne(
            'SELECT content_hash FROM property_embedding WHERE property_id = :propertyId',
            ['propertyId' => $propertyId],
        );

        return $result === false ? null : (string)$result;
    }

    public function findSimilar(array $embedding, int $limit = 10): array
    {
        if ($embedding === []) return [];

        $ids = $this->connection
            ->fetchFirstColumn(
                'SELECT property_id
                FROM property_embedding
                WHERE embedding <=> CAST(:embedding AS vector) <= :maxDistance
                ORDER BY embedding <=> CAST(:embedding AS vector) ASC
                LIMIT :limit',
                [
                    'embedding' => VectorLiteral::from($embedding),
                    'maxDistance' => self::SIMILARITY_MAX_DISTANCE,
                    'limit' => $limit,
                ],
                [
                    'limit' => ParameterType::INTEGER,
                ],
            );

        return array_map('intval', $ids);
    }
}

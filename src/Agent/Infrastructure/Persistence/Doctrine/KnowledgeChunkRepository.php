<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeItem;
use App\Agent\Domain\Exception\RepositoryException;
use App\Agent\Domain\Repository\Knowledge\KnowledgeChunkRepositoryInterface;
use App\Shared\Infrastructure\Doctrine\Repository\Pgvector\VectorLiteral;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\ParameterType;
use Throwable;

final readonly class KnowledgeChunkRepository implements KnowledgeChunkRepositoryInterface
{
    public function __construct(private Connection $connection)
    {
    }

    public function findHashesBySource(string $source): array
    {
        try {
            return $this->connection->fetchAllKeyValue(
                'SELECT content_hash, id FROM knowledge_chunk WHERE source = :s',
                ['s' => $source],
            );
        } catch (Exception $e) {
            throw new RepositoryException('Failed to find hashes by source.', 0, $e);
        }
    }

    public function sync(string $source, string $title, array $removeIds, array $newChunks): void
    {
        try {
            $this->connection->transactional(function () use ($source, $title, $removeIds, $newChunks): void {

                foreach ($removeIds as $id) {
                    $this->connection->executeStatement('DELETE FROM knowledge_chunk WHERE id = :id', ['id' => $id]);
                }

                foreach ($newChunks as $chunk) {

                    $id = $this->connection->fetchOne(
                        'INSERT INTO knowledge_chunk (source, title, heading, content, content_hash, created_at)
                        VALUES (:source, :title, :heading, :content, :hash, NOW()) RETURNING id',
                        [
                            'source' => $source,
                            'title' => $title,
                            'heading' => $chunk['heading'],
                            'content' => $chunk['content'],
                            'hash' => $chunk['hash'],
                        ],
                    );

                    $this->connection->executeStatement(
                        'INSERT INTO knowledge_chunk_embedding (chunk_id, embedding) VALUES (:id, CAST(:v AS vector))',
                        ['id' => $id, 'v' => VectorLiteral::from($chunk['embedding'])],
                    );
                }
            });
        } catch (Throwable $e) {
            throw new RepositoryException('Failed to sync knowledge chunks.', $e);
        }
    }

    public function removeExceptSources(array $sources): int
    {
        try {
            if ($sources === []) {
                return $this->connection
                    ->executeStatement('DELETE FROM knowledge_chunk');
            }

            return $this->connection
                ->executeStatement(
                    'DELETE FROM knowledge_chunk WHERE source NOT IN (:s)',
                    ['s' => $sources],
                    ['s' => ArrayParameterType::STRING],
                );
        } catch (Exception $e) {
            throw new RepositoryException('Failed to remove chunks except sources.', $e);
        }
    }

    public function findNearest(array $embedding, int $limit): array
    {
        try {
            $rows = $this->connection
                ->fetchAllAssociative(
                    'SELECT c.title, c.heading, c.content, e.embedding <=> CAST(:v AS vector) AS distance
                    FROM knowledge_chunk c
                    INNER JOIN knowledge_chunk_embedding e ON e.chunk_id = c.id
                    ORDER BY distance
                    LIMIT :limit',
                    [
                        'v' => VectorLiteral::from($embedding),
                        'limit' => $limit
                    ],
                    [
                        'limit' => ParameterType::INTEGER
                    ],
                );
        } catch (Exception $e) {
            throw new RepositoryException('Failed to find nearest chunks.', $e);
        }

        return array_map(
            static fn(array $r): SearchKnowledgeItem => new SearchKnowledgeItem(
                $r['title'],
                $r['heading'],
                $r['content'],
                (float)$r['distance']
            ), $rows,
        );
    }
}

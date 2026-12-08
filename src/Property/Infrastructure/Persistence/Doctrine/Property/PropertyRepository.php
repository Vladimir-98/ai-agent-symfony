<?php

declare(strict_types=1);

namespace App\Property\Infrastructure\Persistence\Doctrine\Property;

use App\Property\Domain\Entity\Property;
use App\Property\Domain\Enum\PropertyStatus;
use App\Property\Domain\Exceptiion\RepositoryException;
use App\Property\Domain\Repository\Property\PropertyData;
use App\Property\Domain\Repository\Property\PropertyRepositoryInterface;
use App\Property\Domain\Repository\Property\PropertySearchCriteria;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use App\Shared\Infrastructure\Doctrine\Repository\Pgvector\VectorLiteral;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\ParameterType;

class PropertyRepository extends AbstractRepository implements PropertyRepositoryInterface
{
    public function create(Property $property): int
    {
        return $this->store($property);
    }

    public function find(int $id): ?Property
    {
        return $this->entityManager
            ->getRepository(Property::class)
            ->find($id);
    }

    public function findByIds(array $ids): array
    {
        if ($ids === []) return [];

        return $this->entityManager
            ->getRepository(Property::class)
            ->findBy(['id' => $ids]);
    }

    public function fetchBatch(int $afterId, int $limit): array
    {
        $sql = <<<SQL
                    SELECT
                        p.id,
                        p.advantages,
                        pe.content_hash
                    FROM property p
                    LEFT JOIN property_embedding pe ON pe.property_id = p.id
                    WHERE p.id > :afterId
                        AND p.advantages IS NOT NULL
                        AND json_array_length(p.advantages) > 0
                    ORDER BY p.id ASC
                    LIMIT :limit
                SQL;

        $rows = $this->entityManager
            ->getConnection()
            ->fetchAllAssociative(
                $sql,
                ['afterId' => $afterId, 'limit' => $limit],
                ['afterId' => ParameterType::INTEGER, 'limit' => ParameterType::INTEGER]
            );

        return array_map(
            static fn(array $row): array => [
                'id' => $row['id'],
                'advantages' => $row['advantages'],
                'content_hash' => $row['content_hash'],
            ],
            $rows
        );
    }

    public function findExistingIds(array $ids): array
    {
        $ids = array_values(array_unique($ids));

        if ($ids === []) return [];

        try {
            $existing = $this->entityManager
                ->getConnection()
                ->fetchFirstColumn(
                    'SELECT id FROM property WHERE id IN (:ids)',
                    ['ids' => $ids],
                    ['ids' => ArrayParameterType::INTEGER],
                );

            return array_map('intval', $existing);
        } catch (Exception $e) {
            throw new RepositoryException('Failed to fetch ids.', $e);
        }
    }

    public function search(PropertySearchCriteria $criteria): array
    {
        $qb = $this->entityManager
            ->getConnection()
            ->createQueryBuilder()
            ->select(
                'p.id',
                'p.type',
                'p.rooms',
                'p.area',
                'p.floor',
                'p.floors_total',
                'p.city',
                'p.district',
                'p.price',
                'p.description',
                'p.advantages'
            )
            ->from('property', 'p')
            ->where('p.status = :status')
            ->setParameter('status', PropertyStatus::Active->value)
            ->setMaxResults(
                min($criteria->limit, self::MAX_LIMIT),
            );

        if ($criteria->roomsMin !== null) {
            $qb->andWhere('p.rooms >= :roomsMin')
               ->setParameter('roomsMin', $criteria->roomsMin);
        }

        if ($criteria->roomsMax !== null) {
            $qb->andWhere('p.rooms <= :roomsMax')
               ->setParameter('roomsMax', $criteria->roomsMax);
        }

        if ($criteria->priceMax !== null) {
            $qb->andWhere('p.price <= :priceMax')
               ->setParameter('priceMax', $criteria->priceMax);
        }

        if ($criteria->floorMin !== null) {
            $qb->andWhere('p.floor >= :floorMin')
               ->setParameter('floorMin', $criteria->floorMin);
        }

        if ($criteria->areaMin !== null) {
            $qb->andWhere('p.area >= :areaMin')
               ->setParameter('areaMin', $criteria->areaMin);
        }

        if ($criteria->type !== null) {
            $qb->andWhere('p.type = :type')
               ->setParameter('type', $criteria->type->value);
        }

        if ($criteria->city !== null) {
            $qb->andWhere('p.city ILIKE :city')
               ->setParameter('city', $this->like($criteria->city));
        }

        if ($criteria->district !== null) {
            $qb->andWhere('p.district ILIKE :district')
               ->setParameter('district', $this->like($criteria->district));
        }

        if ($criteria->embedding !== []) {
            $distance = 'pe.embedding <=> CAST(:queryEmbedding AS vector)';

            $qb->addSelect($distance . ' AS distance')
               ->innerJoin(
                   'p',
                   'property_embedding',
                   'pe',
                   'pe.property_id = p.id',
               )
               ->andWhere($distance . ' <= :maxDistance')
               ->setParameter('queryEmbedding', VectorLiteral::from($criteria->embedding))
               ->setParameter('maxDistance', self::SIMILARITY_MAX_DISTANCE)
               ->addOrderBy($distance, 'ASC')
               ->addOrderBy('p.id', 'ASC');

        } else {
            $qb->orderBy('p.price', 'ASC')
               ->addOrderBy('p.id', 'ASC');
        }

        try {
            $rows = $qb->executeQuery()->fetchAllAssociative();
        } catch (Exception $e) {
            throw new RepositoryException('Failed to search properties.', 0, $e);
        }

        return array_map(
            fn(array $row): PropertyData => new PropertyData(
                id: $row['id'],
                type: $row['type'],
                rooms: (int)$row['rooms'],
                area: (float)$row['area'],
                floor: (int)$row['floor'],
                floorsTotal: (int)$row['floors_total'],
                city: $row['city'],
                district: $row['district'],
                price: (int)$row['price'],
                description: $this->compactDescription((string)$row['description']),
            ),
            $rows,
        );
    }

    private function like(string $value): string
    {
        return '%' . addcslashes($value, '%_\\') . '%';
    }

    private function compactDescription(string $description): string
    {
        return mb_strlen($description) > self::DESCRIPTION_LENGTH
            ? mb_substr($description, 0, self::DESCRIPTION_LENGTH) . '…'
            : $description;
    }
}

<?php

declare(strict_types=1);

namespace App\Property\Domain\Repository\Property;

use App\Property\Domain\Entity\Property;
use App\Property\Domain\Exceptiion\RepositoryException;
use Doctrine\DBAL\Exception;

interface PropertyRepositoryInterface
{
    public const int MAX_LIMIT = 10;

    public const int DESCRIPTION_LENGTH = 300;

    const float SIMILARITY_MAX_DISTANCE = 0.31;

    public function create(Property $property): int;

    public function find(int $id): ?Property;

    /**
     * @param list<int> $ids
     * @return list<Property>
     */
    public function findByIds(array $ids): array;

    /**
     * @return list<array{
     *     id: int,
     *     description: string,
     *     content_hash: string
     * }>
     * @throws Exception
     */
    public function fetchBatch(int $afterId, int $limit): array;

    /**
     * @param list<int> $ids
     * @return list<int>
     * @throws RepositoryException
     */
    public function findExistingIds(array $ids): array;

    /**
     * @return list<PropertyData>
     * @throws RepositoryException
     */
    public function search(PropertySearchCriteria $criteria): array;
}

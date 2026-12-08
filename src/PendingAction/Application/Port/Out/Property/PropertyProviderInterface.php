<?php

declare(strict_types=1);

namespace App\PendingAction\Application\Port\Out\Property;

interface PropertyProviderInterface
{
    /**
     * @param list<int> $propertyIds
     * @return list<int>
     */
    public function findExistingIds(array $propertyIds): array;
}

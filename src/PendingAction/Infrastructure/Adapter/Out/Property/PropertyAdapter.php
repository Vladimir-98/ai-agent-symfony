<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Adapter\Out\Property;

use App\PendingAction\Application\Port\Out\Property\PropertyProviderInterface;
use App\Property\Domain\Exceptiion\RepositoryException;
use App\Property\Domain\Repository\Property\PropertyRepositoryInterface;

final readonly class PropertyAdapter implements PropertyProviderInterface
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository,
    )
    {
    }

    public function findExistingIds(array $propertyIds): array
    {
        try {
            return $this->propertyRepository->findExistingIds($propertyIds);
        } catch (RepositoryException $e) {
            return [];
        }
    }
}

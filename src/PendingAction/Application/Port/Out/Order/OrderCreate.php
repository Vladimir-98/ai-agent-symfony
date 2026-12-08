<?php

declare(strict_types=1);

namespace App\PendingAction\Application\Port\Out\Order;

final readonly class OrderCreate
{
    /**
     * @param list<int> $propertyIds
     */
    public function __construct(
        public string $clientUuid,
        public array $propertyIds,
        public ?array $criteria,
        public ?string $summary,
    )
    {
    }
}

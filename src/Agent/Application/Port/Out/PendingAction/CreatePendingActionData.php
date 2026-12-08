<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\PendingAction;

final readonly class CreatePendingActionData
{
    public function __construct(
        public string $userUuid,
        public string $sessionUuid,
        public string $clientUuid,
        public string $summary,
        public array $criteria,
        public array $propertyIds,
    )
    {
    }
}

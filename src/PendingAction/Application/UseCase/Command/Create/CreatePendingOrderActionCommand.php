<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Command\Create;

final readonly class CreatePendingOrderActionCommand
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

<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Command\Reject;

final readonly class RejectPendingActionCommand
{
    public function __construct(
        public int $id,
        public string $userUuid,
        public bool $isAdmin = false,
    )
    {
    }
}

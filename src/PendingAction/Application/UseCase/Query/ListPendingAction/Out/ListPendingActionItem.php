<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Query\ListPendingAction\Out;

final readonly class ListPendingActionItem
{
    public function __construct(
        public int $id,
        public string $status,
        public ?string $summary,
    )
    {
    }
}

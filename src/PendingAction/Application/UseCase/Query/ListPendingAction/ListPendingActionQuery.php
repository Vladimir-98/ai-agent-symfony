<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Query\ListPendingAction;

final readonly class ListPendingActionQuery
{
    public function __construct(
        public string $userUuid,
        public bool $isAdmin = false,
        public ?string $status = null,
        public int $offset = 0,
        public int $limit = 10,
    )
    {
    }
}

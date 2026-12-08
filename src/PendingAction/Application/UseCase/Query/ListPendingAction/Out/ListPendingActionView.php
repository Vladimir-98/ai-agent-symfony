<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Query\ListPendingAction\Out;

final readonly class ListPendingActionView
{
    /**
     * @param list<ListPendingActionItem> $items
     */
    public function __construct(
        public array $items,
        public int $total
    )
    {
    }
}

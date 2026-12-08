<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\ListSessions\Out;

final readonly class ListSessionsView
{
    /**
     * @param list<ListSessionsItemView> $items
     */
    public function __construct(public array $items, public int $total)
    {
    }
}

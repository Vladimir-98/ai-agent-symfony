<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\ListSessions\Out;

final readonly class ListSessionsItemView
{
    public function __construct(
        public string $uuid,
        public ?string $summary,
    )
    {
    }
}

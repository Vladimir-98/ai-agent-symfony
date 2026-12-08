<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\ListSessions;

final readonly class ListSessionsQuery
{
    public function __construct(
        public string $userUuid,
        public bool $isAdmin = false,
        public ?string $clientUuid,
        public int $offset = 0,
        public int $limit = 10,
    )
    {
    }
}

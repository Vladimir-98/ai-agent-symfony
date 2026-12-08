<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\GetSession;

final readonly class GetSessionWithMessageQuery
{
    public function __construct(
        public string $sessionUuid,
        public string $userUuid,
        public bool $isAfter = true,
        public bool $isAdmin = false,
    )
    {
    }
}

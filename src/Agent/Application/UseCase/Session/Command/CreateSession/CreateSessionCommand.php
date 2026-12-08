<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CreateSession;

final readonly class CreateSessionCommand
{
    public function __construct(
        public string $uuid,
        public string $userUuid,
        public ?string $clientUuid = null,
    )
    {
    }
}

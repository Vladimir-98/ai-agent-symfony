<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CreateMessage;

final readonly class CreateMessageCommand
{
    public function __construct(
        public string $sessionUuid,
        public string $userUuid,
        public string $role,
        public string $content,
    )
    {
    }
}

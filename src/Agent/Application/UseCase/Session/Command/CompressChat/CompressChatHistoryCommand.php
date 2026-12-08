<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CompressChat;

final readonly class CompressChatHistoryCommand
{
    public function __construct(
        public string $sessionUuid,
        public string $userUuid,
    )
    {
    }
}

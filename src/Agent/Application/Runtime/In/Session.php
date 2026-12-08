<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime\In;

use App\Agent\Application\Runtime\Message;

final readonly class Session
{
    /**
     * @param list<Message> $messages
     */
    public function __construct(
        public string $uuid,
        public array $messages,
        public ?string $summary,
        public ?string $clientUuid,
    )
    {
    }
}

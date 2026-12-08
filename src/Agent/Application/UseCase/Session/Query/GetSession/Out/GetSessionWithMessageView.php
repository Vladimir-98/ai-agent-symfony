<?php

namespace App\Agent\Application\UseCase\Session\Query\GetSession\Out;

use App\Agent\Application\Runtime\Message;

final readonly class GetSessionWithMessageView
{
    /** @param list<Message> $messages */
    public function __construct(
        public ?string $summary,
        public array $messages,
        public ?string $clientUuid,
    )
    {
    }
}

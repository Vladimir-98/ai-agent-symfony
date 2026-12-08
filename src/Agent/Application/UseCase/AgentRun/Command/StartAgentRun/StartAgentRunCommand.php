<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Command\StartAgentRun;

final readonly class StartAgentRunCommand
{
    public function __construct(
        public string $uuid,
        public string $userUuid,
        public string $startedAt,
    )
    {
    }
}

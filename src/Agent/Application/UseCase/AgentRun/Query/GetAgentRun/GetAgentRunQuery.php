<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun;

final readonly class GetAgentRunQuery
{
    public function __construct(
        public string $uuid,
    )
    {
    }
}

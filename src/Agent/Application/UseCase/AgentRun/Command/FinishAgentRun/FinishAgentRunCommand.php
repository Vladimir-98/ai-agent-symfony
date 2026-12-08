<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Command\FinishAgentRun;

final readonly class FinishAgentRunCommand
{
    public function __construct(
        public string $runUuid,
        public string $status,
        public string $finishedAt,
        public int $inputTokens,
        public int $outputTokens,
        public float $costUsd,
        public ?string $failureReason = null,
    )
    {
    }
}

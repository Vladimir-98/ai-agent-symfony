<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Command\RecordAgentRun;

final readonly class RecordAgentStepCommand
{
    public function __construct(
        public string $runUuid,
        public int $position,
        public string $type,
        public string $name,
        public int $durationMs,
        public ?array $input,
        public ?string $output,
        public bool $isTruncated,
        public ?int $inputTokens,
        public ?int $outputTokens,
        public ?float $costUsd,
        public bool $isError,
        public ?string $errorMessage,
        public ?array $attempts,
    )
    {
    }
}

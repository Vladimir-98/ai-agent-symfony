<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out;

/**
 * Трасса одного запуска агента: сводка по запуску и список его шагов.
 */
final readonly class AgentRunView
{
    /**
     * @param list<AgentStepItem> $steps
     */
    public function __construct(
        public string $runUuid,
        public string $status,
        public string $manager,
        public string $startedAt,
        public ?string $finishedAt,
        public int $inputTokens,
        public int $outputTokens,
        public float $costUsd,
        public ?string $failureReason,
        public array $steps,
    )
    {
    }
}

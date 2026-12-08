<?php

declare(strict_types=1);

namespace App\Agent\Application\Trace;

/**
 * Состояние трассы одного запуска агента.
 * Создаётся рекордером при старте запуска и живёт до его конца в памяти.
 * Держит uuid запуска, номер последнего шага и накопленные токены со
 * стоимостью.
 */
final class AgentRunTrace
{
    private int $stepPosition = 0;
    private int $inputTokens = 0;
    private int $outputTokens = 0;
    private float $costUsd = 0.0;

    public function __construct(
        private readonly string $runUuid,
        private readonly string $startedAt,
        private bool $started = false,
    )
    {
    }

    public function getRunUuid(): string
    {
        return $this->runUuid;
    }

    public function incrementStepPosition(): int
    {
        return ++$this->stepPosition;
    }

    public function addUsage(int $inputTokens, int $outputTokens, float $costUsd): void
    {
        $this->inputTokens += $inputTokens;
        $this->outputTokens += $outputTokens;
        $this->costUsd += $costUsd;
    }

    public function getInputTokens(): int
    {
        return $this->inputTokens;
    }

    public function getOutputTokens(): int
    {
        return $this->outputTokens;
    }

    public function getCostUsd(): float
    {
        return $this->costUsd;
    }

    public function getStartedAt(): string
    {
        return $this->startedAt;
    }

    public function markStarted(): void
    {
        $this->started = true;
    }

    public function isStarted(): bool
    {
        return $this->started;
    }
}

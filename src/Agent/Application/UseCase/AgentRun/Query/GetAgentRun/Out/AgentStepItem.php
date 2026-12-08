<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out;

/**
 * Один шаг запуска агента (вызов модели или тула) для вывода.
 */
final readonly class AgentStepItem
{
    /**
     * @param array<string, mixed>|null $input аргументы тула или сводка запроса к модели
     * @param array<int, array<string, mixed>>|null $attempts попытки переключения моделей у llm-шага
     */
    public function __construct(
        public int $position,
        public string $type,
        public string $name,
        public ?array $input,
        public ?string $output,
        public bool $isTruncated,
        public ?int $inputTokens,
        public ?int $outputTokens,
        public ?float $costUsd,
        public int $durationMs,
        public bool $isError,
        public ?string $errorMessage,
        public ?array $attempts,
    )
    {
    }
}

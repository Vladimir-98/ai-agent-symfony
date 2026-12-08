<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Out;

use App\LlmGateway\Llm\Enum\LlmAttemptOutcome;

/**
 * Попытка обратиться к Модели внутри FallbackLlmClient.
 */
final readonly class LlmAttempt
{
    public function __construct(
        public string $clientName,
        public LlmAttemptOutcome $outcome,
        public ?string $error = null,
        public int $durationMs = 0,
    )
    {
    }

    /**
     * @return array{
     *     client: string,
     *     outcome: string,
     *     error: string|null,
     *     duration_ms: int
     * }
     */
    public function toArray(): array
    {
        return [
            'client' => $this->clientName,
            'outcome' => $this->outcome->value,
            'error' => $this->error,
            'duration_ms' => $this->durationMs,
        ];
    }
}

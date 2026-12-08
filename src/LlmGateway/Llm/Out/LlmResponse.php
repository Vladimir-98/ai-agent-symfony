<?php

namespace App\LlmGateway\Llm\Out;

use App\Agent\Application\Tool\Dto\ToolCall;

/**
 * Ответ Модели.
 */
final readonly class LlmResponse
{
    /**
     * @param list<ToolCall> $toolCalls
     * @param list<LlmAttempt> $attempts
     */
    public function __construct(
        public string $text,
        public array $toolCalls,
        public Usage $usage,
        public string $stopReason,
        public string $modelName,
        public array $attempts = [],
    )
    {
    }

    /**
     * Возвращает копию ответа со списком попыток.
     *
     * @param list<LlmAttempt> $attempts
     */
    public function withAttempts(array $attempts): self
    {
        return new self(
            $this->text,
            $this->toolCalls,
            $this->usage,
            $this->stopReason,
            $this->modelName,
            $attempts,
        );
    }
}

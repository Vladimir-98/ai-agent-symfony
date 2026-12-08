<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Out;

/**
 * Статистика использования токенов LLM.
 */
final readonly class Usage
{
    public function __construct(
        public int $inputTokens,
        public int $outputTokens,
    )
    {
    }
}

<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Out;

/**
 * Статистика использования токенов.
 */
final readonly class EmbeddingUsage
{
    public function __construct(public int $inputTokens)
    {
    }
}

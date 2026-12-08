<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Out;

/**
 * Результат создания эмбеддинга.
 */
final readonly class EmbeddingResponse
{
    /**
     * @param list<float> $embedding
     */
    public function __construct(
        public array $embedding,
        public string $modelName,
        public EmbeddingUsage $usage,
    )
    {
    }
}

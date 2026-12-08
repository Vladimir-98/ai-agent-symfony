<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\In;

use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;

/**
 * Запрос на создание эмбеддинга.
 */
final readonly class EmbeddingRequest
{
    public function __construct(
        public string $text,
        public EmbeddingPurpose $purpose
    )
    {
    }
}

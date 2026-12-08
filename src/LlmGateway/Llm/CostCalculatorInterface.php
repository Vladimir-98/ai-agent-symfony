<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm;

use App\LlmGateway\Embedding\Out\EmbeddingResponse;
use App\LlmGateway\Llm\Out\LlmResponse;
use InvalidArgumentException;

/**
 * Расчёта стоимости вызовов LLM и embedding-моделей в USD.
 */
interface CostCalculatorInterface
{
    /**
     * @throws InvalidArgumentException
     */
    public function calculateLlm(LlmResponse $response): float;

    /**
     * @throws InvalidArgumentException
     */
    public function calculateEmbedding(EmbeddingResponse $response): float;
}

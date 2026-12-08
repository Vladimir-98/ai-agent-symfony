<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm;

use App\LlmGateway\Embedding\Out\EmbeddingResponse;
use App\LlmGateway\Llm\Out\LlmResponse;
use InvalidArgumentException;

final readonly class CostCalculator implements CostCalculatorInterface
{
    /**
     * @param array<string, array{
     *     model: string,
     *     input: float,
     *     output: float
     * }> $modelPricing Тарифы LLM.
     *
     * @param array<string, array{
     *     model: string,
     *     input: float
     * }> $embeddingPricing Тарифы embedding-моделей.
     */
    public function __construct(
        private array $modelPricing,
        private array $embeddingPricing,
    )
    {
    }

    public function calculateLlm(LlmResponse $response): float
    {
        foreach ($this->modelPricing as $pricing) {
            if ($pricing['model'] !== $response->modelName) {
                continue;
            }

            return (
                    $response->usage->inputTokens * $pricing['input']
                    + $response->usage->outputTokens * $pricing['output']
                ) / 1_000_000;
        }

        throw new InvalidArgumentException(sprintf(
            'Pricing is not configured for LLM model "%s".',
            $response->modelName,
        ));
    }

    public function calculateEmbedding(EmbeddingResponse $response): float
    {
        foreach ($this->embeddingPricing as $pricing) {
            if ($pricing['model'] !== $response->modelName) {
                continue;
            }

            return (
                    $response->usage->inputTokens * $pricing['input']
                ) / 1_000_000;
        }

        throw new InvalidArgumentException(sprintf(
            'Pricing is not configured for embedding model "%s".',
            $response->modelName,
        ));
    }
}

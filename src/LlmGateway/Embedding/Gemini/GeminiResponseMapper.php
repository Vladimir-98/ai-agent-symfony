<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Gemini;

use App\LlmGateway\Embedding\Out\EmbeddingResponse;
use App\LlmGateway\Embedding\Out\EmbeddingUsage;
use App\LlmGateway\Exception\ProviderRequestException;

final readonly class GeminiResponseMapper
{
    /**
     * @param array<string, mixed> $data
     * @throws ProviderRequestException
     */
    public function toResponse(array $data, string $model, int $dimensions): EmbeddingResponse
    {
        $values = $data['embedding']['values'] ?? null;
        $inputTokens = $data['usageMetadata']['promptTokenCount'] ?? 0;

        return new EmbeddingResponse(
            embedding: $this->parseValues($values, $dimensions),
            modelName: $model,
            usage: new EmbeddingUsage(inputTokens: $inputTokens),
        );
    }

    /**
     * @param array<string, mixed> $data
     * @return list<EmbeddingResponse>
     * @throws ProviderRequestException
     */
    public function toResponseBatch(array $data, int $expectedCount, string $model, int $dimensions): array
    {
        $embeddings = $data['embeddings'] ?? null;

        if (!is_array($embeddings) || count($embeddings) !== $expectedCount) {
            throw new ProviderRequestException('Gemini API returned an incorrect number of embeddings.');
        }

        return array_map(
            fn(array $item): EmbeddingResponse => new EmbeddingResponse(
                embedding: $this->parseValues($item['values'] ?? null, $dimensions),
                modelName: $model,
                usage: new EmbeddingUsage(0),
            ),
            array_values($embeddings),
        );
    }

    /**
     * @return list<float>
     */
    private function parseValues(mixed $values, int $dimensions): array
    {
        if (!is_array($values) || count($values) !== $dimensions) {
            throw new ProviderRequestException('Gemini API returned an embedding with an incorrect dimension.');
        }

        foreach ($values as $value) {
            if (!is_int($value) && !is_float($value)) {
                throw new ProviderRequestException('Gemini API returned incorrect embedding values.');
            }
        }

        return array_map(static fn(int|float $v): float => (float)$v, array_values($values));
    }
}

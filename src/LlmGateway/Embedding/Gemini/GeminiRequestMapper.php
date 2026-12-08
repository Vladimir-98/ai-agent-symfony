<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Gemini;

use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\LlmGateway\Exception\ProviderInvalidArgumentException;

final readonly class GeminiRequestMapper
{
    /**
     * @return array<string, mixed>
     */
    public function toPayload(EmbeddingRequest $request, int $dimensions): array
    {
        return $this->buildItem($request, $dimensions);
    }

    /**
     * @param list<EmbeddingRequest> $requests
     * @return array{requests: list<array<string, mixed>>}
     */
    public function toPayloadBatch(array $requests, string $model, int $dimensions): array
    {
        return [
            'requests' => array_map(
                fn(EmbeddingRequest $r): array => ['model' => 'models/' . $model] + $this->buildItem($r, $dimensions),
                $requests,
            ),
        ];
    }

    private function buildItem(EmbeddingRequest $request, int $dimensions): array
    {
        if (trim($request->text) === '') {
            throw new ProviderInvalidArgumentException(
                'Text used to create an embedding must not be empty.'
            );
        }

        $prefix = $request->purpose === EmbeddingPurpose::QUERY
            ? 'task: search result | query: '
            : 'title: none | text: ';

        return [
            'content' => [
                'parts' => [
                    ['text' => $prefix . $request->text]
                ]
            ],
            'output_dimensionality' => $dimensions,
        ];
    }
}


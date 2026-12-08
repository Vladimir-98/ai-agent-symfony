<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Gemini;

use App\LlmGateway\Embedding\EmbeddingClientInterface;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\LlmGateway\Embedding\Out\EmbeddingResponse;
use App\LlmGateway\Exception\ProviderUnavailableException;
use App\LlmGateway\Http\ProviderResponseGuard;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Клиент Gemini Embedding API
 */
final readonly class GeminiEmbeddingClient implements EmbeddingClientInterface
{
    public function __construct(
        #[Target('gemini.client')]
        private HttpClientInterface $httpClient,
        private ProviderResponseGuard $responseGuard,
        private GeminiRequestMapper $requestMapper,
        private GeminiResponseMapper $responseMapper,
        private string $apiKey,
        private string $model,
        private int $dimensions,
    )
    {
    }

    public function getName(): string
    {
        return 'gemini-embedding:' . $this->model;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function post(string $action, array $payload): array
    {
        try {
            $response = $this->httpClient->request(
                'POST',
                '/v1beta/models/' . $this->model . $action,
                [
                    'headers' => ['x-goog-api-key' => $this->apiKey],
                    'json' => $payload,
                ],
            );

            $this->responseGuard->assertSuccessful($response, $this->model);

            return $response->toArray(false);

        } catch (ExceptionInterface $e) {
            throw new ProviderUnavailableException(
                $this->model . ' API request failed.',
                previous: $e,
            );
        }
    }

    public function embed(EmbeddingRequest $request): EmbeddingResponse
    {
        $data = $this->post(':embedContent',
            $this->requestMapper->toPayload($request, $this->dimensions)
        );

        return $this->responseMapper->toResponse($data, $this->model, $this->dimensions);
    }

    public function embedBatch(array $requests): array
    {
        if ($requests === []) return [];

        $data = $this->post(
            ':batchEmbedContents',
            $this->requestMapper->toPayloadBatch($requests, $this->model, $this->dimensions)
        );

        return $this->responseMapper->toResponseBatch($data, count($requests), $this->model, $this->dimensions);
    }
}


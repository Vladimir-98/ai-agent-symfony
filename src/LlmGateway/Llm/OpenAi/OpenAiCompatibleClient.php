<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\OpenAi;

use App\LlmGateway\Exception\ProviderUnavailableException;
use App\LlmGateway\Exception\RateLimitException;
use App\LlmGateway\Http\ProviderResponseGuard;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\LlmClientInterface;
use App\LlmGateway\Llm\Out\LlmResponse;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Адаптер (OpenAI-совместимый chat completions API).
 */
final readonly class OpenAiCompatibleClient implements LlmClientInterface
{
    private const string ENDPOINT = 'chat/completions';

    public function __construct(
        private HttpClientInterface $httpClient,
        private ProviderResponseGuard $responseGuard,
        private OpenAiRequestMapper $requestMapper,
        private OpenAiResponseMapper $responseMapper,
        private RateLimiterFactory $rateLimiter,
        private string $provider,
        private string $apiKey,
        private string $model,
    )
    {
    }

    public function getName(): string
    {
        return $this->provider . ':' . $this->model;
    }

    public function chat(LlmRequest $request): LlmResponse
    {
        $localLimit = $this->rateLimiter->create($this->getName())->consume();

        if (!$localLimit->isAccepted()) {
            throw new RateLimitException(
                retryAfter: max(0, $localLimit->getRetryAfter()->getTimestamp() - time()),
                message: "{$this->getName()} local rate limit exceeded.",
            );
        }

        try {
            $response = $this->httpClient->request('POST', self::ENDPOINT, [
                'auth_bearer' => $this->apiKey,
                'json' => $this->requestMapper->toPayload($request, $this->model),
            ]);

            $this->responseGuard->assertSuccessful($response, $this->getName());

            return $this->responseMapper->toResponse($response->toArray(false), $this->model);

        } catch (ExceptionInterface $e) {
            throw new ProviderUnavailableException(
                "{$this->getName()} API request failed.",
                previous: $e,
            );
        }
    }
}

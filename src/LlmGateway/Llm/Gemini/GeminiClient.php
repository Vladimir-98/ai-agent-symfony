<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Gemini;

use App\LlmGateway\Exception\ProviderUnavailableException;
use App\LlmGateway\Exception\RateLimitException;
use App\LlmGateway\Http\ProviderResponseGuard;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\LlmClientInterface;
use App\LlmGateway\Llm\Out\LlmResponse;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Адаптер Gemini API (generateContent).
 */
final readonly class GeminiClient implements LlmClientInterface
{
    public function __construct(
        #[Target('gemini.client')]
        private HttpClientInterface $http,
        #[Target('limiter.gemini')]
        private RateLimiterFactory $rateLimiter,
        private GeminiRequestMapper $requestMapper,
        private GeminiResponseMapper $responseMapper,
        private ProviderResponseGuard $responseGuard,
        private string $apiKey,
        private string $model,
    )
    {
    }

    public function getName(): string
    {
        return 'gemini:' . $this->model;
    }

    public function chat(LlmRequest $request): LlmResponse
    {
        $limit = $this->rateLimiter->create($this->getName())->consume();
        if (!$limit->isAccepted()) {
            throw new RateLimitException(
                retryAfter: max(0, $limit->getRetryAfter()->getTimestamp() - time()),
                message: "{$this->model} local rate limit exceeded.",
            );
        }

        try {
            $response = $this->http->request(
                'POST',
                '/v1beta/models/' . $this->model . ':generateContent',
                [
                    'headers' => ['x-goog-api-key' => $this->apiKey],
                    'json' => $this->requestMapper->toPayload($request),
                ]
            );

            $this->responseGuard->assertSuccessful($response, $this->model);

            return $this->responseMapper->toResponse($response->toArray(false), $this->model);

        } catch (ExceptionInterface $e) {
            throw new ProviderUnavailableException(
                $this->model . ' API request failed.',
                previous: $e,
            );
        }
    }
}

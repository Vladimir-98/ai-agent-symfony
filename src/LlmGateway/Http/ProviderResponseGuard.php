<?php

declare(strict_types=1);

namespace App\LlmGateway\Http;

use App\LlmGateway\Exception\ProviderAccessException;
use App\LlmGateway\Exception\ProviderRequestException;
use App\LlmGateway\Exception\ProviderUnavailableException;
use App\LlmGateway\Exception\RateLimitException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\HttpExceptionInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

final class ProviderResponseGuard
{
    private const int DEFAULT_RETRY_AFTER = 60;

    /**
     * @throws ExceptionInterface
     */
    public function assertSuccessful(ResponseInterface $response, string $provider): void
    {
        $status = $response->getStatusCode();

        match (true) {
            $status === 429 => throw new RateLimitException(
                retryAfter: $this->retryAfter($response),
                message: "{$provider} API rate limit exceeded.",
            ),
            $status === 401, $status === 403 => throw new ProviderAccessException(
                "{$provider} API authentication or access failed."
            ),
            $status >= 500 => throw new ProviderUnavailableException(
                "{$provider} API returned HTTP {$status}."
            ),
            $status >= 400 => throw new ProviderRequestException(
                "{$provider} API rejected the request: " . $this->errorMessage($response)
            ),
            default => null,
        };
    }

    /**
     * @throws ExceptionInterface
     * @throws HttpExceptionInterface
     */
    private function retryAfter(ResponseInterface $response): int
    {
        $header = $response->getHeaders(false)['retry-after'][0] ?? self::DEFAULT_RETRY_AFTER;

        return max(0, (int)$header);
    }

    /**
     * @throws ExceptionInterface
     * @throws HttpExceptionInterface
     */
    private function errorMessage(ResponseInterface $response): string
    {
        $body = json_decode($response->getContent(false), true);
        $message = $body['error']['message'] ?? null;

        return is_string($message) ? $message : 'Unknown API error';
    }
}

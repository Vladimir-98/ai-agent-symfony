<?php

declare(strict_types=1);

namespace App\LlmGateway\Exception;

/**
 * Модель ограничила частоту запросов.
 */
final class RateLimitException extends LlmException implements FailoverableException
{
    public function __construct(
        public int $retryAfter,
        string $message = 'LLM provider rate limit exceeded.'
    )
    {
        parent::__construct($message);
    }
}

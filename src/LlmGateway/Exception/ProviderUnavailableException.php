<?php

declare(strict_types=1);

namespace App\LlmGateway\Exception;

use Throwable;

/**
 * Модель не доступна уровни 5xx.
 */
final class ProviderUnavailableException extends LlmException implements FailoverableException
{
    public function __construct(
        string $message = 'LLM provider is unavailable.',
        int $code = 0,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}

<?php

declare(strict_types=1);

namespace App\LlmGateway\Exception;

use Throwable;

/**
 * Модель отклонил сам запрос.
 */
final class ProviderRequestException extends LlmException
{
    public function __construct(
        string $message = 'LLM provider rejected the request.',
        int $code = 0,
        ?Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);
    }
}

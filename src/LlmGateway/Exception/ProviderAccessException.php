<?php

declare(strict_types=1);

namespace App\LlmGateway\Exception;

use Throwable;

/**
 * Нет доступа к самой Модели
 */
final class ProviderAccessException extends LlmException implements FailoverableException
{
    public function __construct(
        string $message = 'LLM provider access or billing failure.',
        int $code = 0,
        ?Throwable $previous = null,
    )
    {
        parent::__construct($message, $code, $previous);
    }
}

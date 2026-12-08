<?php

declare(strict_types=1);

namespace App\Agent\Application\Exception\PendingAction;

use Throwable;

final class PendingActionCreationFailedException extends \RuntimeException
{
    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

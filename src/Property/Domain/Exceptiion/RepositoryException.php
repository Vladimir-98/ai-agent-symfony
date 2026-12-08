<?php

declare(strict_types=1);

namespace App\Property\Domain\Exceptiion;

use RuntimeException;
use Throwable;

final class RepositoryException extends RuntimeException
{
    public function __construct(string $message, ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}

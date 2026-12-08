<?php

declare(strict_types=1);

namespace App\User\Domain\Exception;

use RuntimeException;

class UserAlreadyExistsException extends RuntimeException
{
    public const string MESSAGE = 'User already exists.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

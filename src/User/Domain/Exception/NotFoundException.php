<?php

declare(strict_types=1);

namespace App\User\Domain\Exception;

use DomainException;

final class NotFoundException extends DomainException
{
    public const string MESSAGE = 'User not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

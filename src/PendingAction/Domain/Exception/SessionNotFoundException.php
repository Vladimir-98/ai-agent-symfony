<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class SessionNotFoundException extends DomainException
{
    public const string MESSAGE = 'Related session not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

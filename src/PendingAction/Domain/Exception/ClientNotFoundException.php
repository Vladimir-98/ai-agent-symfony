<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class ClientNotFoundException extends DomainException
{
    public const string MESSAGE = 'Related client not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class NotProcessableException extends DomainException
{
    public const string MESSAGE = 'Pending action cannot be processed.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

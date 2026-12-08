<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class NotFoundException extends DomainException
{
    const string MESSAGE = 'Pending аction not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

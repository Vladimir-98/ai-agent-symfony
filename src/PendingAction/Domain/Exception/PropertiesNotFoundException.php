<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class PropertiesNotFoundException extends DomainException
{
    const string MESSAGE = 'One or more properties were not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

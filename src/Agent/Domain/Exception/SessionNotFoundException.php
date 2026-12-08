<?php

declare(strict_types=1);

namespace App\Agent\Domain\Exception;

use DomainException;

final class SessionNotFoundException extends DomainException
{
    const string MESSAGE = 'Session not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

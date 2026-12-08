<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Exception;

use DomainException;

final class EmptySummaryException extends DomainException
{
    const string MESSAGE = 'Summary cannot be empty.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

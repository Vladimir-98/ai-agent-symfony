<?php

declare(strict_types=1);

namespace App\Agent\Domain\Exception;

use DomainException;

final class AgentRunNotFoundException extends DomainException
{
    public const string MESSAGE = 'Agent run not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

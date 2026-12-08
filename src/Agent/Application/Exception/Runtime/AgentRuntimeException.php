<?php

declare(strict_types=1);

namespace App\Agent\Application\Exception\Runtime;

final class AgentRuntimeException extends \RuntimeException
{
    const string MESSAGE = 'The service is temporarily unavailable. Please try again later.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

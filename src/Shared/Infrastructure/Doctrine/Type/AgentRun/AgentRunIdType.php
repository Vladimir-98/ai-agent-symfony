<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Type\AgentRun;

use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use App\Shared\Infrastructure\Doctrine\Type\IdentityType;

final class AgentRunIdType extends IdentityType
{
    protected function identityClass(): string
    {
        return AgentRunId::class;
    }
}

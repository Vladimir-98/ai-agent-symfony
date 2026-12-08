<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Type\Session;

use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Infrastructure\Doctrine\Type\IdentityType;

final class SessionIdType extends IdentityType
{
    protected function identityClass(): string
    {
        return SessionId::class;
    }
}

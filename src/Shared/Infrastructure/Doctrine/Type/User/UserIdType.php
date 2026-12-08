<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Type\User;

use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Type\IdentityType;

final class UserIdType extends IdentityType
{
    protected function identityClass(): string
    {
        return UserId::class;
    }
}

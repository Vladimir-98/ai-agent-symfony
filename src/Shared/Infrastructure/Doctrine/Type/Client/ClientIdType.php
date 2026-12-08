<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Type\Client;

use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Infrastructure\Doctrine\Type\IdentityType;

final class ClientIdType extends IdentityType
{
    protected function identityClass(): string
    {
        return ClientId::class;
    }
}

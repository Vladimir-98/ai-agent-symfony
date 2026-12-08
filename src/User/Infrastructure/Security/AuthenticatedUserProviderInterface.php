<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Security;

interface AuthenticatedUserProviderInterface
{
    public function get(): AuthenticatedUser;
}

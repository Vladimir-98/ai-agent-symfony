<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Security;

final readonly class AuthenticatedUser
{
    public function __construct(
        public string $uuid,
        public bool $isAdmin,
        public string $email,
        public float $dailyBudget,
    )
    {
    }
}

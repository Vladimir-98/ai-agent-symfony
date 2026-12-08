<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\User;

final readonly class UserView
{
    public function __construct(
        public string $uuid,
        public string $email,
        public float $dailyBudgetUsd,
    )
    {
    }
}

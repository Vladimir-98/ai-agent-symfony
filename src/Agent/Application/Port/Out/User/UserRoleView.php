<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\User;

final readonly class UserRoleView
{
    public function __construct(
        public int $id,
        public array $allowedTools,
        public float $dailyBudget,
    )
    {
    }
}

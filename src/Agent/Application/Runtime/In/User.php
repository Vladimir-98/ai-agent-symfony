<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime\In;

final readonly class User
{
    public function __construct(
        public int $id,
        public string $uuid,
        public array $allowedTools,
        public float $dailyBudget,
    )
    {
    }
}

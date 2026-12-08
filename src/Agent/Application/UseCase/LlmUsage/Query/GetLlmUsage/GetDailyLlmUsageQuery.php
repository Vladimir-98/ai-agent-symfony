<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage;

final readonly class GetDailyLlmUsageQuery
{
    public function __construct(
        public string $userUuid,
        public string $dayStart,
    )
    {
    }
}

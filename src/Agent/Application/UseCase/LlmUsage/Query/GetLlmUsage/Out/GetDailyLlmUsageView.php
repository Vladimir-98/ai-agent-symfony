<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage\Out;

final readonly class GetDailyLlmUsageView
{
    public function __construct(public float $cost)
    {
    }
}

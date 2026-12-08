<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\LlmUsage\Command\CreateLlmUsage;

final readonly class CreateLlmUsageCommand
{
    public function __construct(
        public string $userUuid,
        public string $model,
        public int $inputTokens,
        public int $outputTokens,
        public float $costUsd,
    )
    {
    }

}

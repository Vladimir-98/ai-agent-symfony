<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

/**
 * Факты об одном шаге eval-кейса: что ответил агент и что при этом произошло.
 */
final readonly class EvalStepFacts
{
    public function __construct(
        public string $say,
        public ?string $answer,
        public array $tools,
        public ?string $runUuid,
        public bool $completed,
        public int $inputTokens,
        public int $outputTokens,
        public float $costUsd,
        public int $durationMs,
        public ?string $error = null,
    )
    {
    }
}

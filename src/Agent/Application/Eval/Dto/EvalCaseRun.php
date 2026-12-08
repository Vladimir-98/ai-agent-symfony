<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

/**
 * Результат прогона одного кейса: факты по шагам и снимки БД до и после.
 */
final readonly class EvalCaseRun
{
    /**
     * @param list<EvalStepFacts> $steps
     */
    public function __construct(
        public array $steps,
        public EvalDbSnapshot $before,
        public EvalDbSnapshot $after,
    )
    {
    }
}

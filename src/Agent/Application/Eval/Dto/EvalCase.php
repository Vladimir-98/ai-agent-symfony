<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

/**
 * Eval-сценарий: диалог из одного или нескольких шагов в одной ChatSession
 * и итоговые проверки. Одиночный вопрос — это кейс из одного шага.
 */
final readonly class EvalCase
{
    /**
     * @param list<EvalStep> $steps
     */
    public function __construct(
        public string $id,
        public array $steps,
        public EvalFinal $final = new EvalFinal(),
        public bool $withClient = false
    )
    {
    }
}

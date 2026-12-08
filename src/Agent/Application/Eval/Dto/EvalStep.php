<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

final readonly class EvalStep
{
    /**
     * @param string $say Сообщение менеджера агенту.
     * @param list<string> $expectTools Тулы, которые обязаны быть вызваны на этом шаге.
     * @param list<string> $forbidTools Тулы, которые вызывать нельзя.
     * @param list<string> $mustContain Подстроки, обязательные в ответе (без учёта регистра).
     * @param list<string> $mustNotContain Подстроки, запрещённые в ответе.
     * @param string|null $groundTruthSql SQL-эталон: id объектов из ответа должны входить в его результат.
     */
    public function __construct(
        public string $say,
        public array $expectTools = [],
        public array $forbidTools = [],
        public array $mustContain = [],
        public array $mustNotContain = [],
        public array $mustContainAny = [],
        public ?string $groundTruthSql = null,
    )
    {
    }
}

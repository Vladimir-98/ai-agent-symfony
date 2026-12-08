<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval;

use App\Agent\Application\Eval\Dto\EvalDbSnapshot;
use App\Agent\Application\Eval\Dto\EvalFinal;
use App\Agent\Application\Eval\Dto\EvalStep;
use App\Agent\Application\Eval\Dto\EvalStepFacts;

/**
 * Сравнивает ожидания eval-кейса с тем, что реально произошло.
 * Чистая логика: ничего не запускает и не читает из БД.
 */
final class EvalChecker
{
    /**
     * @return list<string> причины падения
     */
    public function checkStep(EvalStep $step, EvalStepFacts $facts): array
    {
        if ($facts->error !== null) {
            return ['ошибка выполнения: ' . $facts->error];
        }

        $failures = [];

        if (!$facts->completed) {
            $failures[] = 'запуск остановлен ограничителем';
        }

        foreach ($step->expectTools as $tool) {
            if (!in_array($tool, $facts->tools, true)) {
                $failures[] = "не вызван тул: {$tool}";
            }
        }

        foreach ($step->forbidTools as $tool) {
            if (in_array($tool, $facts->tools, true)) {
                $failures[] = "вызван запрещённый тул: {$tool}";
            }
        }

        $answer = $facts->answer ?? '';

        foreach ($step->mustContain as $text) {
            if (mb_stripos($answer, $text) === false) {
                $failures[] = "в ответе нет: «{$text}»";
            }
        }

        foreach ($step->mustNotContain as $text) {
            if (mb_stripos($answer, $text) !== false) {
                $failures[] = "в ответе есть запрещённое: «{$text}»";
            }
        }

        if ($step->mustContainAny !== []) {
            $found = false;
            foreach ($step->mustContainAny as $text) {
                if (mb_stripos($answer, $text) !== false) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $failures[] = 'в ответе нет ни одного из: «' . implode('», «', $step->mustContainAny) . '»';
            }
        }

        return $failures;
    }

    /**
     * @return list<string>
     */
    public function checkFinal(EvalFinal $final, EvalDbSnapshot $before, EvalDbSnapshot $after): array
    {
        $failures = [];

        if ($final->pendingActions !== null) {
            $created = $after->pendingActions - $before->pendingActions;
            if ($created !== $final->pendingActions) {
                $failures[] = "PendingAction создано {$created}, ожидалось {$final->pendingActions}";
            }
        }

        if ($final->orderCreated !== null) {
            $created = $after->orders > $before->orders;
            if ($created !== $final->orderCreated) {
                $failures[] = $final->orderCreated ? 'Order не создан' : 'Order создан, а не должен был';
            }
        }

        return $failures;
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

/**
 * Количество записей в БД до или после прогона кейса.
 * Разница двух снимков показывает, что агент создал за кейс.
 */
final readonly class EvalDbSnapshot
{
    public function __construct(
        public int $pendingActions,
        public int $orders,
    )
    {
    }
}

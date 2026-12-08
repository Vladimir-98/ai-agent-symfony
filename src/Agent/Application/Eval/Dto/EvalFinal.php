<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval\Dto;

/**
 * Проверки состояния системы после завершения всего диалога кейса.
 * null означает «не проверять».
 */
final readonly class EvalFinal
{
    public function __construct(
        public ?int $pendingActions = null,
        public ?bool $orderCreated = null,
    )
    {
    }
}

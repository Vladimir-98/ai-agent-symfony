<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime\Out;

use App\Agent\Application\Runtime\Message;

final readonly class LoopResponse
{
    /**
     * Итог одного запуска агентного цикла.
     * Хранит финальный текст для менеджера и полную историю сообщений запуска (включая вызовы тулов).
     * Флаг $completed отличает нормальное завершение от остановки по лимиту итераций.
     *
     * @param list<Message> $messages
     */
    public function __construct(
        public string $text,
        public array $messages,
        public bool $completed = true,
        public ?string $runUuid = null,
    )
    {
    }
}

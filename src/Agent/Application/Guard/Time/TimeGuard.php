<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard\Time;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Guard\GuardInterface;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;

/**
 * Проверяет время выполнения модели
 */
final readonly class TimeGuard implements GuardInterface
{
    public function __construct(private int $maxSeconds = 60)
    {
    }

    public function getName(): string
    {
        return 'time_guard';
    }

    public function check(LoopContext $loopContext, User $user): void
    {
        if ($loopContext->elapsedSeconds() >= $this->maxSeconds) {
            throw new GuardException(sprintf(
                'Запрос выполняется дольше %s сек. Остановлено.',
                $this->maxSeconds,
            ));
        }
    }
}

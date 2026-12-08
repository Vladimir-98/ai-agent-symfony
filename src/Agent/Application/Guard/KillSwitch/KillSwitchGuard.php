<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard\KillSwitch;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Guard\GuardInterface;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;

/**
 * Аварийный выключатель агента.
 * Если флаг включён, запрещает любой запрос к модели.
 */
final readonly class KillSwitchGuard implements GuardInterface
{
    public function __construct(
        private bool $enabled,
    )
    {
    }

    public function getName(): string
    {
        return 'kill_switch';
    }

    public function check(LoopContext $loopContext, User $user): void
    {
        if ($this->enabled) {
            throw new GuardException(
                'Сервис ассистента временно приостановлен. Обратитесь к администратору.',
            );
        }
    }
}

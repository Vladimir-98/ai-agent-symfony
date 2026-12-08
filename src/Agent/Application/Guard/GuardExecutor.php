<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;
use Throwable;

/**
 * Выполняет все гарды перед запросом к модели.
 */
final readonly class GuardExecutor
{
    public function __construct(private GuardRegistry $registry)
    {
    }

    public function check(LoopContext $loopContext, User $user): void
    {
        foreach ($this->registry->guards as $guard) {
            try {
                $guard->check($loopContext, $user);
            } catch (GuardException $e) {
                throw $e;
            } catch (Throwable $e) {
                throw new GuardException('Проверка запуска не выполнена, запрос остановлен.', 0, $e);
            }
        }
    }
}

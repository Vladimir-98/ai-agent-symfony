<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard\Iteration;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Guard\GuardInterface;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;

/**
 * Проверяет количество итерации модели
 */
final readonly class IterationGuard implements GuardInterface
{
    public function __construct(private int $maxIterations = 8)
    {
    }

    public function getName(): string
    {
        return 'iteration_guard';
    }

    public function check(LoopContext $loopContext, User $user): void
    {
            if ($loopContext->iteration() >= $this->maxIterations) {
            throw new GuardException(
                sprintf(
                    'Достигнут лимит шагов (%s). Попробуйте переформулировать запрос',
                    $this->maxIterations
                )
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;

/**
 * Ограничитель агентного цикла, который проверяется перед каждым запросом к модели.
 */
interface GuardInterface
{
    public function getName(): string;

    /**
     * @throws GuardException
     */
    public function check(LoopContext $loopContext, User $user): void;
}

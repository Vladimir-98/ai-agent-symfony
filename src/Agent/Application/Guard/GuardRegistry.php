<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard;

use LogicException;

/**
 * Собирает все гарды из контейнера (тег app.agent_guard)
 */
final class GuardRegistry
{
    /**
     * @var array<string, GuardInterface>
     */
    public array $guards = [];

    /**
     * @param iterable<GuardInterface> $guards
     *
     * @throws LogicException
     */
    public function __construct(iterable $guards)
    {
        foreach ($guards as $guard) {
            $name = $guard->getName();

            if (isset($this->guards[$name])) {
                throw new LogicException("Guard '$name' already exists.");
            }

            $this->guards[$name] = $guard;
        }
    }
}

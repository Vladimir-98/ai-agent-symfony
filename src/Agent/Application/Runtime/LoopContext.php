<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime;

use DateTimeImmutable;

/**
 * Состояние одного запуска агента.
 */
final class LoopContext
{
    private int $iterations = 0;

    private readonly DateTimeImmutable $startedAt;

    public function __construct()
    {
        $this->startedAt = new DateTimeImmutable();
    }

    public function incrementIterations(): void
    {
        ++$this->iterations;
    }

    public function iteration(): int
    {
        return $this->iterations;
    }

    public function elapsedSeconds(): int
    {
        $currentTime = new DateTimeImmutable()->getTimestamp();
        return $currentTime - $this->startedAt->getTimestamp();
    }
}

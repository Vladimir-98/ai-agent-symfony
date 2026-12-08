<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\AgentStep;

use App\Agent\Domain\Entity\AgentRun;
use App\Agent\Domain\Entity\AgentStep;
use Doctrine\DBAL\Exception;

interface AgentStepRepositoryInterface
{
    public function create(AgentStep $step): void;

    /**
     * @throws Exception
     */
    public function existsByRunAndPosition(int $runId, int $position): bool;

    /**
     * @return list<AgentStep>
     */
    public function findByRun(AgentRun $run): array;

}

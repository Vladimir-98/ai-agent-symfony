<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\AgentRun;

use App\Agent\Domain\Entity\AgentRun;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use Doctrine\DBAL\Exception;

interface AgentRunRepositoryInterface
{
    public function create(AgentRun $run): void;

    public function findByUuid(AgentRunId $uuid): ?AgentRun;

    /**
     * @throws Exception
     */
    public function existsByUuid(AgentRunId $uuid): bool;

}

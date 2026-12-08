<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Domain\Entity\AgentRun;
use App\Agent\Domain\Entity\AgentStep;
use App\Agent\Domain\Repository\AgentStep\AgentStepRepositoryInterface;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use SortDirection;

final class AgentStepRepository extends AbstractRepository implements AgentStepRepositoryInterface
{
    public function create(AgentStep $step): void
    {
        $this->store($step);
    }

    public function existsByRunAndPosition(int $runId, int $position): bool
    {
        return (bool)$this->entityManager
            ->getConnection()
            ->fetchOne(
                'SELECT EXISTS (
                    SELECT 1
                    FROM agent_step
                    WHERE run_id = :runId
                        AND position = :position
                )',
                [
                    'runId' => $runId,
                    'position' => $position,
                ],
            );
    }

    public function findByRun(AgentRun $run): array
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('s')
            ->from(AgentStep::class, 's')
            ->where('s.run = :run')
            ->setParameter('run', $run)
            ->orderBy('s.position', SortDirection::Ascending)
            ->getQuery()
            ->getResult();
    }
}

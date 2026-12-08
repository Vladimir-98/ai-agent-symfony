<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Domain\Entity\AgentRun;
use App\Agent\Domain\Repository\AgentRun\AgentRunRepositoryInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;

final  class AgentRunRepository extends AbstractRepository implements AgentRunRepositoryInterface
{
    public function create(AgentRun $run): void
    {
        $this->store($run);
    }

    public function findByUuid(AgentRunId $uuid): ?AgentRun
    {
        return $this->entityManager
            ->getRepository(AgentRun::class)
            ->findOneBy(['uuid' => $uuid]);
    }

    public function existsByUuid(AgentRunId $uuid): bool
    {
        return (bool)$this->entityManager
            ->getConnection()
            ->fetchOne(
                'SELECT EXISTS (SELECT 1 FROM agent_run WHERE uuid = :uuid )',
                ['uuid' => $uuid->value()]
            );
    }
}

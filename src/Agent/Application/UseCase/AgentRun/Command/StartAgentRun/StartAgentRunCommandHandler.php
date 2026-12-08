<?php

namespace App\Agent\Application\UseCase\AgentRun\Command\StartAgentRun;

use App\Agent\Domain\Entity\AgentRun;
use App\Agent\Domain\Repository\AgentRun\AgentRunRepositoryInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use App\Shared\Domain\ValueObject\User\UserId;
use DateTimeImmutable;
use Doctrine\DBAL\Exception;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Записывает начало runtime.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class StartAgentRunCommandHandler
{
    public function __construct(
        private AgentRunRepositoryInterface $agentRunRepository
    )
    {
    }

    /**
     * @throws Exception
     */
    public function __invoke(StartAgentRunCommand $command): void
    {
        $runUuid = AgentRunId::fromString($command->uuid);

        if ($this->agentRunRepository->existsByUuid($runUuid)) {
            return;
        }

        $this->agentRunRepository->create(
            new AgentRun(
                uuid: $runUuid,
                user: UserId::fromString($command->userUuid),
                startedAt: DateTimeImmutable::createFromFormat(DATE_ATOM, $command->startedAt),
            )
        );
    }
}

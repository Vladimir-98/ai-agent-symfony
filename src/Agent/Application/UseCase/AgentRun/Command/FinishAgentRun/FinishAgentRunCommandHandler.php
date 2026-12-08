<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Command\FinishAgentRun;

use App\Agent\Domain\Enum\AgentRunStatus;
use App\Agent\Domain\Exception\AgentRunNotFoundException;
use App\Agent\Domain\Repository\AgentRun\AgentRunRepositoryInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use DateTimeImmutable;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Записывает конец runtime
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class FinishAgentRunCommandHandler
{
    public function __construct(
        private AgentRunRepositoryInterface $agentRunRepository,
    )
    {
    }

    /**
     * @throws AgentRunNotFoundException
     */
    public function __invoke(FinishAgentRunCommand $command): void
    {
        $agentRun = $this->agentRunRepository->findByUuid(AgentRunId::fromString($command->runUuid))
            ?? throw new AgentRunNotFoundException();

        if ($agentRun->getStatus() !== AgentRunStatus::Running) {
            return;
        }

        $agentRun->finish(
            AgentRunStatus::from($command->status),
            DateTimeImmutable::createFromFormat(DATE_ATOM, $command->finishedAt),
            $command->inputTokens,
            $command->outputTokens,
            $command->costUsd,
            $command->failureReason,
        );

        $this->agentRunRepository->create($agentRun);
    }
}

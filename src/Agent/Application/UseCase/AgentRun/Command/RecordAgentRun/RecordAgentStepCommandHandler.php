<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Command\RecordAgentRun;

use App\Agent\Application\Exception\Runtime\AgentRuntimeException;
use App\Agent\Domain\Entity\AgentStep;
use App\Agent\Domain\Enum\AgentStepType;
use App\Agent\Domain\Repository\AgentRun\AgentRunRepositoryInterface;
use App\Agent\Domain\Repository\AgentStep\AgentStepRepositoryInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Throwable;

/**
 * Пишет один шаг runtime.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class RecordAgentStepCommandHandler
{
    public function __construct(
        private AgentRunRepositoryInterface $agentRuns,
        private AgentStepRepositoryInterface $agentStepRepository,
        private LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws AgentRuntimeException
     */
    public function __invoke(RecordAgentStepCommand $command): void
    {
        try {
            $agentRun = $this->agentRuns->findByUuid(AgentRunId::fromString($command->runUuid))
                ?? throw new AgentRuntimeException();

            if ($this->agentStepRepository->existsByRunAndPosition($agentRun->getId(), $command->position)) {
                return;
            }

            $this->agentStepRepository->create(
                new AgentStep(
                    run: $agentRun,
                    position: $command->position,
                    type: AgentStepType::from($command->type),
                    name: $command->name,
                    durationMs: $command->durationMs,
                    input: $command->input,
                    output: $command->output,
                    isTruncated: $command->isTruncated,
                    inputTokens: $command->inputTokens,
                    outputTokens: $command->outputTokens,
                    costUsd: $command->costUsd,
                    isError: $command->isError,
                    errorMessage: $command->errorMessage,
                    attempts: $command->attempts,
                )
            );

        } catch (Throwable $exception) {
            $this->logger->error('HANDLER STEP' . $exception->getMessage());
            throw new AgentRuntimeException();
        }
    }
}

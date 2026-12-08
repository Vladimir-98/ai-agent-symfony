<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun;

use App\Agent\Application\Port\Out\User\UserProviderInterface;
use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out\AgentRunView;
use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out\AgentStepItem;
use App\Agent\Domain\Exception\AgentRunNotFoundException;
use App\Agent\Domain\Exception\UserNotFoundException;
use App\Agent\Domain\Repository\AgentRun\AgentRunRepositoryInterface;
use App\Agent\Domain\Repository\AgentStep\AgentStepRepositoryInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Собирает трассу запуска агента из AgentRun и AgentStep.
 */
#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetAgentRunQueryHandler
{
    public function __construct(
        private AgentRunRepositoryInterface $agentRunRepository,
        private AgentStepRepositoryInterface $agentStepRepository,
        private UserProviderInterface $userContextProvider,
    )
    {
    }

    /**
     * @throws UserNotFoundException
     * @throws AgentRunNotFoundException
     */
    public function __invoke(GetAgentRunQuery $query): AgentRunView
    {
        $run = $this->agentRunRepository->findByUuid(AgentRunId::fromString($query->uuid));

        if ($run === null) {
            throw new AgentRunNotFoundException();
        }

        $user = $this->userContextProvider->getByUuid($run->getUser()->value());

        $steps = array_map(
            static fn($s) => new AgentStepItem(
                position: $s->getPosition(),
                type: $s->getType()->value,
                name: $s->getName(),
                input: $s->getInput(),
                output: $s->getOutput(),
                isTruncated: $s->isTruncated(),
                inputTokens: $s->getInputTokens(),
                outputTokens: $s->getOutputTokens(),
                costUsd: $s->getCostUsd(),
                durationMs: $s->getDurationMs(),
                isError: $s->isError(),
                errorMessage: $s->getErrorMessage(),
                attempts: $s->getAttempts(),
            ),
            $this->agentStepRepository->findByRun($run),
        );

        return new AgentRunView(
            runUuid: $run->getUuid()->value(),
            status: $run->getStatus()->value,
            manager: $user->email,
            startedAt: $run->getStartedAt()->format(DATE_ATOM),
            finishedAt: $run->getFinishedAt()?->format(DATE_ATOM),
            inputTokens: $run->getInputTokens(),
            outputTokens: $run->getOutputTokens(),
            costUsd: $run->getCostUsd(),
            failureReason: $run->getFailureReason(),
            steps: $steps,
        );
    }
}

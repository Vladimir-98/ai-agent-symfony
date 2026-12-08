<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\LlmUsage\Command\CreateLlmUsage;

use App\Agent\Domain\Entity\LlmUsage;
use App\Agent\Domain\Repository\LlmUsage\LlmUsageRepositoryInterface;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Пишет строку расхода только для пользователя.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreateLlmUsageCommandHandler
{
    public function __construct(
        private LLmUsageRepositoryInterface $llmRepository
    )
    {
    }

    public function __invoke(CreateLlmUsageCommand $command): void
    {
        $this->llmRepository->create(
            new LlmUsage(
                user: UserId::fromString($command->userUuid),
                model: $command->model,
                inputTokens: $command->inputTokens,
                outputTokens: $command->outputTokens,
                costUsd: $command->costUsd,
            )
        );
    }
}

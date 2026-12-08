<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CreateMessage;

use App\Agent\Domain\Entity\ChatMessage;
use App\Agent\Domain\Enum\Role;
use App\Agent\Domain\Exception\SessionNotFoundException;
use App\Agent\Domain\Repository\ChatSession\ChatMessageRepositoryInterface;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Сохранение сообщений чата
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreateMessageCommandHandler
{
    public function __construct(
        private ChatMessageRepositoryInterface $messageRepository,
        private ChatSessionRepositoryInterface $chatSessionRepository,
    )
    {
    }

    /**
     * @throws SessionNotFoundException
     */
    public function __invoke(CreateMessageCommand $command): void
    {
        $session = $this->chatSessionRepository->findOneByUuidAndUser(
            uuid: SessionId::fromString($command->sessionUuid),
            userUuid: UserId::fromString($command->userUuid)
        );

        if ($session === null) {
            throw new SessionNotFoundException();
        }

        $this->messageRepository->create(
            new ChatMessage(
                $session,
                Role::from($command->role),
                $command->content
            )
        );
    }
}

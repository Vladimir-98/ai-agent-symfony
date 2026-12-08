<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CreateSession;

use App\Agent\Application\Port\Out\Client\ClientProviderInterface;
use App\Agent\Domain\Entity\ChatSession;
use App\Agent\Domain\Exception\ClientNotFoundException;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Создание сессий.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreateSessionCommandHandler
{
    public function __construct(
        private ChatSessionRepositoryInterface $sessionRepository,
        private ClientProviderInterface $clientProvider,
    )
    {
    }

    /**
     * @throws ClientNotFoundException
     */
    public function __invoke(CreateSessionCommand $command): void
    {
        $client = null;
        if ($command->clientUuid !== null) {
            $clientUuid = $this->clientProvider->getByUuid($command->clientUuid)->uuid;
            $client = ClientId::fromString($clientUuid);
        }

        $this->sessionRepository->create(
            new ChatSession(
                user: UserId::fromString($command->userUuid),
                uuid: SessionId::fromString($command->uuid),
                client: $client
            )
        );
    }
}

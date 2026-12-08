<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Command\Create;

use App\PendingAction\Application\Port\Out\Property\PropertyProviderInterface;
use App\PendingAction\Application\Port\Out\Session\SessionProviderInterface;
use App\PendingAction\Application\UseCase\Message\NotifyManagerMessage;
use App\PendingAction\Domain\Entity\PendingAction;
use App\PendingAction\Domain\Enum\PendingActionType;
use App\PendingAction\Domain\Exception\EmptySummaryException;
use App\PendingAction\Domain\Exception\PropertiesNotFoundException;
use App\PendingAction\Domain\Exception\SessionNotFoundException;
use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use App\Shared\Application\Port\In\Messenger\AsyncBusInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Обработчик подготовки заявки. Собирает payload и сохраняет PendingAction.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreatePendingOrderActionCommandHandler
{
    public function __construct(
        private PendingActionRepositoryInterface $pendingActionRepository,
        private SessionProviderInterface $sessionProvider,
        private PropertyProviderInterface $propertyProvider,
    )
    {
    }

    /**
     * @throws EmptySummaryException
     * @throws PropertiesNotFoundException
     * @throws SessionNotFoundException
     */
    public function __invoke(CreatePendingOrderActionCommand $command): void
    {
        if (trim($command->summary) === '') {
            throw new EmptySummaryException();
        }

        $ids = array_values(array_unique($command->propertyIds));
        $propertyIds = $this->propertyProvider->findExistingIds($ids);

        if ($ids === [] || count($propertyIds) !== count($ids)) {
            throw new PropertiesNotFoundException();
        }

        if (!$this->sessionProvider->existsByUserAndClient($command->sessionUuid, $command->userUuid, $command->clientUuid)) {
            throw new SessionNotFoundException();
        }

        $action = new PendingAction(
            user: UserId::fromString($command->userUuid),
            session: SessionId::fromString($command->sessionUuid),
            type: PendingActionType::CreateOrder,
            payload: [
                'client_uuid' => $command->clientUuid,
                'summary' => $command->summary,
                'criteria' => $command->criteria,
                'property_ids' => $propertyIds,
            ],
        );

        $this->pendingActionRepository->create($action);
    }
}

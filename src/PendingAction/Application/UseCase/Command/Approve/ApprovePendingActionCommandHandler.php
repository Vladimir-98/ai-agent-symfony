<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Command\Approve;

use App\PendingAction\Application\Port\Out\Order\OrderCreate;
use App\PendingAction\Application\Port\Out\Order\OrderProviderInterface;
use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Domain\Enum\PendingActionType;
use App\PendingAction\Domain\Exception\NotFoundException;
use App\PendingAction\Domain\Exception\NotProcessableException;
use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use DateTimeImmutable;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Подтверждает действие и создает Order
 */
#[AsMessageHandler(bus: 'transaction.bus')]
final readonly class ApprovePendingActionCommandHandler
{
    public function __construct(
        private OrderProviderInterface $orderProvider,
        private PendingActionRepositoryInterface $pendingActionRepository,
    )
    {
    }

    /**
     * @throws NotFoundException
     * @throws NotProcessableException
     */
    public function __invoke(ApprovePendingActionCommand $command): void
    {
        $action = $this->pendingActionRepository->findForUpdate($command->id, $command->userUuid, $command->isAdmin)
            ?? throw new NotFoundException();

        if ($action->getType() !== PendingActionType::CreateOrder || $action->getStatus() !== PendingActionStatus::Pending) {
            throw new NotProcessableException();
        }

        $payload = $action->getPayload();
        $summary = $payload['summary'] ?? null;
        $criteria = $payload['criteria'] ?? [];
        $clientUuid = $payload['client_uuid'] ?? null;
        $propertyIds = $payload['property_ids'] ?? null;

        if (!is_string($clientUuid) || !is_string($summary) || !is_array($propertyIds)) {
            throw new NotProcessableException();
        }

        $this->orderProvider->create(
            new OrderCreate(
                clientUuid: $clientUuid,
                propertyIds: $propertyIds,
                criteria: $criteria,
                summary: $summary,
            )
        );

        $action
            ->setStatus(PendingActionStatus::Approved)
            ->setResolvedAt(new DateTimeImmutable());
    }
}

<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Command\Reject;

use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Domain\Exception\NotFoundException;
use App\PendingAction\Domain\Exception\NotProcessableException;
use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Отклоняет действие
 */
#[AsMessageHandler(bus: 'transaction.bus')]
final readonly class RejectPendingActionCommandHandler
{
    public function __construct(
        private PendingActionRepositoryInterface $pendingActionRepository,
    )
    {
    }

    public function __invoke(RejectPendingActionCommand $command): void
    {
        $action = $this->pendingActionRepository->findForUpdate($command->id, $command->userUuid, $command->isAdmin)
            ?? throw new NotFoundException();

        if ($action->getStatus() !== PendingActionStatus::Pending) {
            throw new NotProcessableException();
        }

        $action
            ->setStatus(PendingActionStatus::Rejected)
            ->setResolvedAt(new \DateTimeImmutable());
    }
}

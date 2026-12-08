<?php

declare(strict_types=1);

namespace App\PendingAction\Application\UseCase\Query\ListPendingAction;

use App\PendingAction\Application\UseCase\Query\ListPendingAction\Out\ListPendingActionItem;
use App\PendingAction\Application\UseCase\Query\ListPendingAction\Out\ListPendingActionView;
use App\PendingAction\Domain\Entity\PendingAction;
use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class ListPendingActionQueryHandler
{
    public function __construct(
        private PendingActionRepositoryInterface $pendingActionRepository
    )
    {
    }

    public function __invoke(ListPendingActionQuery $query): ListPendingActionView
    {
        $actions = $this->pendingActionRepository
            ->findPaginatedByStatus(
                $query->userUuid,
                $query->isAdmin,
                $query->status ? PendingActionStatus::from($query->status) : null,
                $query->offset,
                $query->limit,
            );


        return new ListPendingActionView(
            array_map(
                fn(PendingAction $action): ListPendingActionItem => new ListPendingActionItem(
                    $action->getId(),
                    $action->getStatus()->value,
                    $action->getPayload()['summary'] ?? null
                ),
                $actions['items']
            ),
            $actions['total']
        );
    }
}

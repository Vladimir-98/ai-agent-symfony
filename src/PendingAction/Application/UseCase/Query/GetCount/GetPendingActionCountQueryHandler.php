<?php

namespace App\PendingAction\Application\UseCase\Query\GetCount;

use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetPendingActionCountQueryHandler
{
    public function __construct(
        private PendingActionRepositoryInterface $pendingActionRepository
    )
    {
    }

    public function __invoke(GetPendingActionCountQuery $query): int
    {
        return $this->pendingActionRepository->count();
    }
}

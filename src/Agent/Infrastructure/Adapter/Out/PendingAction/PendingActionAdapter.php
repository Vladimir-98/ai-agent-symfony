<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\PendingAction;

use App\Agent\Application\Exception\PendingAction\PendingActionCreationFailedException;
use App\Agent\Application\Port\Out\PendingAction\CreatePendingActionData;
use App\Agent\Application\Port\Out\PendingAction\PendingActionProviderInterface;
use App\PendingAction\Application\UseCase\Command\Create\CreatePendingOrderActionCommand;
use App\PendingAction\Application\UseCase\Query\GetCount\GetPendingActionCountQuery;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use DomainException;

final readonly class PendingActionAdapter implements PendingActionProviderInterface
{

    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    )
    {
    }

    public function create(CreatePendingActionData $pendingActionData): void
    {
        try {
            $this->commandBus->dispatch(new CreatePendingOrderActionCommand(
                userUuid: $pendingActionData->userUuid,
                sessionUuid: $pendingActionData->sessionUuid,
                clientUuid: $pendingActionData->clientUuid,
                summary: $pendingActionData->summary,
                criteria: $pendingActionData->criteria,
                propertyIds: $pendingActionData->propertyIds,
            ));
        } catch (DomainException $e) {
            throw new PendingActionCreationFailedException($e->getMessage(), 0, $e);
        }
    }

    public function count(): int
    {
        return $this->queryBus->ask(new GetPendingActionCountQuery());
    }
}

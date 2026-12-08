<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\Approve\v1;

use App\PendingAction\Application\UseCase\Command\Approve\ApprovePendingActionCommand;
use App\PendingAction\Infrastructure\Http\Api\Approve\v1\In\Request;
use App\Shared\Application\Port\In\Messenger\TransactionBusInterface;
use App\User\Infrastructure\Security\AuthenticatedUserProvider;

final readonly class Manager
{
    public function __construct(
        private AuthenticatedUserProvider $authenticatedUserProvider,
        private TransactionBusInterface $transactionBus)
    {
    }

    public function approve(Request $request): void
    {
        $user = $this->authenticatedUserProvider->get();

        $this->transactionBus->dispatch(
            new ApprovePendingActionCommand(
                id: $request->id,
                userUuid: $user->uuid,
                isAdmin: $user->isAdmin,
            )
        );
    }
}

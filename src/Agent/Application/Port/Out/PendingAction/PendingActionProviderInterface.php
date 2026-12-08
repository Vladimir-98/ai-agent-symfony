<?php

namespace App\Agent\Application\Port\Out\PendingAction;

use App\Agent\Application\Exception\PendingAction\PendingActionCreationFailedException;

interface PendingActionProviderInterface
{
    /**
     * @throws PendingActionCreationFailedException
     */
    public function create(CreatePendingActionData $pendingActionData): void;

    public function count(): int;
}

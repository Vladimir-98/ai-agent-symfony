<?php

declare(strict_types=1);

namespace App\PendingAction\Application\Port\Out\Session;

use App\PendingAction\Domain\Exception\SessionNotFoundException;

interface SessionProviderInterface
{
    /**
     * @throws SessionNotFoundException
     */
    public function existsByUserAndClient(string $uuid, string $userUuid, string $clientUuid): bool;
}

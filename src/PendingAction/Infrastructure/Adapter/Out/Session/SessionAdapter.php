<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Adapter\Out\Session;

use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\PendingAction\Application\Port\Out\Session\SessionProviderInterface;
use Doctrine\DBAL\Exception;

final readonly class SessionAdapter implements SessionProviderInterface
{

    public function __construct(
        private ChatSessionRepositoryInterface $chatSessionRepository,
    )
    {
    }

    /**
     * @throws Exception
     */
    public function existsByUserAndClient(string $uuid, string $userUuid, string $clientUuid): bool
    {
        return $this->chatSessionRepository->existsByUserAndClient($uuid, $userUuid, $clientUuid);
    }
}

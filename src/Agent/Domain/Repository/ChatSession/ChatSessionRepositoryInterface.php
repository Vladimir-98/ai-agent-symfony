<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\ChatSession;

use App\Agent\Domain\Entity\ChatSession;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Doctrine\DBAL\Exception;

interface ChatSessionRepositoryInterface
{
    public function create(ChatSession $session): int;

    public function findByUuid(SessionId $uuid): ?ChatSession;

    /**
     * Ищет сессию по внешнему идентификатору; null, если такой нет.
     */
    public function findOneByUuidAndUser(
        SessionId $uuid,
        UserId $userUuid,
        bool $isAdmin = false
    ): ?ChatSession;

    /**
     * Сессии пользователя, свежие сверху.
     *
     * @return array{
     *     items: list<ChatSession>,
     *     total: int
     * }
     */
    public function findPaginatedByUser(
        UserId $userUuid,
        ?ClientId $clientUuid,
        bool $isAdmin,
        int $offset,
        int $limit
    ): array;

    /**
     * @throws Exception
     */
    public function existsByUserAndClient(
        string $uuid,
        string $userUuid,
        string $clientUuid
    ): bool;
}

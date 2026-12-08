<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Domain\Entity\ChatSession;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\Tools\Pagination\OffsetPaginator;
use Doctrine\ORM\Tools\Pagination\Window;
use SortDirection;

final class ChatSessionRepository extends AbstractRepository implements ChatSessionRepositoryInterface
{
    public function create(ChatSession $session): int
    {
        return $this->store($session);
    }

    public function findByUuid(SessionId $uuid): ?ChatSession
    {
        return $this->entityManager
            ->getRepository(ChatSession::class)
            ->findOneBy(['uuid' => $uuid]);
    }

    public function findOneByUuidAndUser(
        SessionId $uuid,
        UserId $userUuid,
        bool $isAdmin = false
    ): ?ChatSession
    {
        $qb = $this->entityManager
            ->getRepository(ChatSession::class)
            ->createQueryBuilder('s')
            ->where('s.uuid = :uuid')
            ->setParameter('uuid', $uuid);

        if (!$isAdmin) {
            $qb->andWhere('s.user = :userUuid')
               ->setParameter('userUuid', $userUuid);
        }

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function findPaginatedByUser(
        UserId $userUuid,
        ?ClientId $clientUuid,
        bool $isAdmin,
        int $offset,
        int $limit
    ): array
    {
        $qb = $this->entityManager
            ->getRepository(ChatSession::class)
            ->createQueryBuilder('c')
            ->orderBy('c.updatedAt', SortDirection::Descending)
            ->addOrderBy('c.uuid', SortDirection::Descending);

        if (!$isAdmin) {
            $qb->andWhere('c.user = :userUuid')
               ->setParameter('userUuid', $userUuid);
        }

        if ($clientUuid !== null) {
            $qb->andWhere('c.client = :clientUuid')
               ->setParameter('clientUuid', $clientUuid);
        }

        $page = new OffsetPaginator()->paginate($qb, new Window($offset, $limit));

        return [
            'items' => iterator_to_array($page, false),
            'total' => $page->getTotalCount(),
        ];
    }

    public function existsByUserAndClient(string $uuid, string $userUuid, string $clientUuid): bool
    {
        return (bool)$this->entityManager
            ->getConnection()
            ->fetchOne(
                'SELECT EXISTS (
                    SELECT 1
                    FROM chat_session
                    WHERE uuid = :uuid
                        AND user_id = :userUuid
                        AND client_id = :clientUuid
                )',
                [
                    'uuid' => $uuid,
                    'userUuid' => $userUuid,
                    'clientUuid' => $clientUuid,
                ]
            );
    }
}

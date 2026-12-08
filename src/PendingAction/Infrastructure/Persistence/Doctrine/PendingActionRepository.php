<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Persistence\Doctrine;

use App\PendingAction\Domain\Entity\PendingAction;
use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Domain\Repository\PendingActionRepositoryInterface;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\OffsetPaginator;
use Doctrine\ORM\Tools\Pagination\Window;
use SortDirection;

final class PendingActionRepository extends AbstractRepository implements PendingActionRepositoryInterface
{
    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct($entityManager);
    }

    public function create(PendingAction $action): int
    {
        return $this->store($action);
    }

    public function findForUpdate(int $id, string $userUuid, bool $isAdmin): ?PendingAction
    {
        $qb = $this->entityManager
            ->getRepository(PendingAction::class)
            ->createQueryBuilder('p')
            ->where('p.id = :id')
            ->setParameter('id', $id);

        if ($isAdmin === false) {
            $qb->andWhere('p.user = :user')
               ->setParameter('user', $userUuid);
        }

        return $qb
            ->getQuery()
            ->setLockMode(LockMode::PESSIMISTIC_WRITE)
            ->getOneOrNullResult();
    }

    public function findPaginatedByStatus(
        string $userUuid,
        bool $isAdmin,
        ?PendingActionStatus $status,
        int $offset,
        int $limit
    ): array
    {
        $qb = $this->entityManager
            ->getRepository(PendingAction::class)
            ->createQueryBuilder('p')
            ->orderBy('p.createdAt', SortDirection::Descending);

        if ($status !== null) {
            $qb->andWhere('p.status = :status')
               ->setParameter('status', $status);
        }

        if ($isAdmin === false) {
            $qb->andWhere('p.user = :user')
               ->setParameter('user', $userUuid);
        }

        $page = new OffsetPaginator()->paginate($qb, new Window($offset, $limit));

        return [
            'items' => iterator_to_array($page, false),
            'total' => $page->getTotalCount(),
        ];
    }

    /**
     * @throws Exception
     */
    public function count(): int
    {
        return (int)$this->entityManager
            ->getConnection()
            ->fetchOne('SELECT COUNT(*) FROM "pending_action"');
    }
}

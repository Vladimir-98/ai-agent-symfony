<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Domain\Entity\ChatMessage;
use App\Agent\Domain\Repository\ChatSession\ChatMessageRepositoryInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use SortDirection;

class ChatMessageRepository extends AbstractRepository implements ChatMessageRepositoryInterface
{
    public function create(ChatMessage $message): int
    {
        return $this->store($message);
    }

    public function findBySessionUuid(SessionId $sessionUuid, ?int $afterId = null): array
    {
        $qb = $this->entityManager
            ->getRepository(ChatMessage::class)
            ->createQueryBuilder('m')
            ->join('m.session', 's')
            ->where('s.uuid = :sessionUuid')
            ->setParameter('sessionUuid', $sessionUuid)
            ->orderBy('m.id', SortDirection::Ascending);

        if ($afterId !== null) {
            $qb->andWhere('m.id > :afterId')
               ->setParameter('afterId', $afterId);
        }

        return $qb->getQuery()->getResult();
    }
}

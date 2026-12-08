<?php

namespace App\Agent\Infrastructure\Persistence\Doctrine;

use App\Agent\Domain\Entity\LlmUsage;
use App\Agent\Domain\Repository\LlmUsage\LlmUsageRepositoryInterface;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;

class LlmUsageRepository extends AbstractRepository implements LlmUsageRepositoryInterface
{
    public function create(LlmUsage $usage): int
    {
        return $this->store($usage);
    }

    public function getCostSince(UserId $userUuid, DateTimeImmutable $since): float
    {
        $result = $this->entityManager
            ->getConnection()
            ->fetchOne(
                'SELECT COALESCE(SUM(cost_usd), 0)
                FROM llm_usage
                WHERE user_id = :userUuid
                AND created_at >= :since',
                [
                    'userUuid' => (string)$userUuid,
                    'since' => $since,
                ],
                [
                    'since' => Types::DATETIME_IMMUTABLE,
                ],
            );

        return (float)$result;
    }
}

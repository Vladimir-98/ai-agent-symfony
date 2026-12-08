<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\LlmUsage;

use App\Agent\Domain\Entity\LlmUsage;
use App\Shared\Domain\ValueObject\User\UserId;
use DateTimeImmutable;
use Doctrine\DBAL\Exception;

interface LlmUsageRepositoryInterface
{
    public function create(LlmUsage $usage): int;

    /**
     * Возвращает сумму стоимости вызовов пользователя с указанного момента.
     *
     * @return float сумма в USD, 0.0 если записей нет
     * @throws Exception
     */
    public function getCostSince(UserId $userUuid, DateTimeImmutable $since): float;
}

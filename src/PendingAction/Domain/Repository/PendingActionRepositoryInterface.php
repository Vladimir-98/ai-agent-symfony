<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Repository;

use App\PendingAction\Domain\Entity\PendingAction;
use App\PendingAction\Domain\Enum\PendingActionStatus;

interface PendingActionRepositoryInterface
{
    public function create(PendingAction $action): int;

    /**
     *  Находит действие с блокировкой строки. Нужен для approve and reject
     */
    public function findForUpdate(int $id, string $userUuid, bool $isAdmin): ?PendingAction;

    /**
     * @return array{
     *     items: list<PendingAction>,
     *     total: int
     * }
     */
    public function findPaginatedByStatus(string $userUuid, bool $isAdmin, ?PendingActionStatus $status, int $offset, int $limit): array;

    public function count(): int;
}

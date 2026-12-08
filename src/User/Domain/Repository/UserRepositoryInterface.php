<?php

declare(strict_types=1);

namespace App\User\Domain\Repository;

use App\Shared\Domain\ValueObject\User\UserId;
use App\User\Domain\Entity\User;
use App\User\Domain\Exception\NotFoundException;
use App\User\Domain\Exception\RepositoryException;

interface UserRepositoryInterface
{
    public function create(User $user): int;

    public function find(int $id): ?User;

    public function findByUuid(UserId $uuid): ?User;

    public function existsByEmail(string $email): bool;

    /**
     * @return array{
     *     user_id: int,
     *     tools: list<string>,  // Разрешенные тулы
     *     dailyBudgetUsd: float // Максимальный бюджет
     * }
     * @throws RepositoryException
     * @throws NotFoundException
     */
    public function getUserRoleData(UserId $uuid): array;
}

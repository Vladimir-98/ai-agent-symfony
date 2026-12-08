<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\User;

use App\Agent\Application\Port\Out\User\UserProviderInterface;
use App\Agent\Application\Port\Out\User\UserRoleView;
use App\Agent\Application\Port\Out\User\UserView;
use App\Agent\Domain\Exception\UserNotFoundException;
use App\Shared\Domain\ValueObject\User\UserId;
use App\User\Domain\Entity\User;
use App\User\Domain\Exception\NotFoundException;
use App\User\Domain\Exception\RepositoryException;
use App\User\Domain\Repository\UserRepositoryInterface;

final readonly class UserAdapter implements UserProviderInterface
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
    }

    public function getEntity(string $uuid): User
    {
        return $this->userRepository->findByUuid(UserId::fromString($uuid))
            ?? throw new UserNotFoundException();
    }

    public function getUserRoleData(string $userUuid): UserRoleView
    {
        try {
            $user = $this->userRepository->getUserRoleData(UserId::fromString($userUuid));
        } catch (NotFoundException|RepositoryException $e) {
            throw new UserNotFoundException();
        }

        return new UserRoleView(
            id: $user['user_id'],
            allowedTools: $user['tools'],
            dailyBudget: $user['daily_budget_usd'],
        );
    }

    public function getByUuid(string $uuid): UserView
    {
        $user = $this->getEntity($uuid);

        return new UserView(
            uuid: $user->getUuid()->value(),
            email: $user->getEmail(),
            dailyBudgetUsd: $user->getDailyBudgetUsd() ?? 0
        );
    }
}

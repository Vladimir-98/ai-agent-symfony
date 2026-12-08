<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Security;

use App\User\Domain\Entity\User;
use LogicException;
use Symfony\Bundle\SecurityBundle\Security;

final readonly class AuthenticatedUserProvider implements AuthenticatedUserProviderInterface
{
    public function __construct(
        private Security $security,
    )
    {
    }

    public function get(): AuthenticatedUser
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            throw new LogicException('Authenticated user of class ' . User::class . ' is required.');
        }

        return new AuthenticatedUser(
            $user->getUuid()->value(),
            $this->security->isGranted('ROLE_ADMIN'),
            $user->getEmail(),
            $user->getDailyBudgetUsd(),

        );
    }
}

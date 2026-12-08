<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\User;

use App\Agent\Domain\Exception\UserNotFoundException;

interface UserProviderInterface
{
    /**
     * @throws UserNotFoundException
     */
    public function getUserRoleData(string $userUuid): UserRoleView;

    /**
     * @throws UserNotFoundException
     */
    public function getByUuid(string $uuid): UserView;

}

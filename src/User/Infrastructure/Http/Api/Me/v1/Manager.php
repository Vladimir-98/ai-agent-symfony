<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Me\v1;

use App\User\Infrastructure\Http\Api\Me\v1\Out\SuccessResponse;
use App\User\Infrastructure\Security\AuthenticatedUserProviderInterface;

final readonly class Manager
{
    public function __construct(
        private AuthenticatedUserProviderInterface $userProvider,
    )
    {
    }

    public function get(): SuccessResponse
    {
        $user = $this->userProvider->get();

        return new SuccessResponse(
            uuid: $user->uuid,
            email: $user->email,
            daily_budget: $user->dailyBudget
        );
    }
}

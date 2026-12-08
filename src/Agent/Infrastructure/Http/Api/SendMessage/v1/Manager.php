<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\SendMessage\v1;

use App\Agent\Application\Runtime\LoopRunner;
use App\Agent\Infrastructure\Http\Api\SendMessage\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\SendMessage\v1\Out\SuccessResponse;
use App\User\Infrastructure\Security\AuthenticatedUserProvider;

final readonly class Manager
{
    public function __construct(
        private AuthenticatedUserProvider $authenticatedUserProvider,
        private LoopRunner $loopRunner,
    )
    {
    }

    public function send(string $sessionUuid, Request $request): SuccessResponse
    {
        $user = $this->authenticatedUserProvider->get();

        $response = $this->loopRunner->ask($user->uuid, $request->message, $sessionUuid);

        return new SuccessResponse(
            answer: $response->text
        );
    }
}

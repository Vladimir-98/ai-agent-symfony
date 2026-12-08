<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\CreateSession\v1;

use App\Agent\Application\UseCase\Session\Command\CreateSession\CreateSessionCommand;
use App\Agent\Infrastructure\Http\Api\CreateSession\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\CreateSession\v1\Out\SuccessResponse;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\User\Infrastructure\Security\AuthenticatedUserProvider;

final readonly class Manager
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private AuthenticatedUserProvider $userProvider,
    )
    {
    }

    public function create(Request $request): SuccessResponse
    {
        $user = $this->userProvider->get();
        $uuid = SessionId::next()->value();

        $this->commandBus->dispatch(
            new CreateSessionCommand(
                uuid: $uuid,
                userUuid: $user->uuid,
                clientUuid: $request->client
            )
        );

        return new SuccessResponse($uuid);
    }
}

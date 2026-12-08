<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\GetSession\v1;

use App\Agent\Application\Runtime\Message;
use App\Agent\Application\UseCase\Session\Query\GetSession\GetSessionWithMessageQuery;
use App\Agent\Application\UseCase\Session\Query\GetSession\Out\GetSessionWithMessageView;
use App\Agent\Infrastructure\Http\Api\GetSession\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\GetSession\v1\Out\Item;
use App\Agent\Infrastructure\Http\Api\GetSession\v1\Out\SuccessResponse;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use App\User\Infrastructure\Security\AuthenticatedUserProviderInterface;

final readonly class Manager
{
    public function __construct(
        private QueryBusInterface $queryBus,
        private AuthenticatedUserProviderInterface $userProvider,
    )
    {
    }

    public function get(string $sessionUuid, Request $request): SuccessResponse
    {
        $user = $this->userProvider->get();

        /** @var GetSessionWithMessageView $session */
        $session = $this->queryBus->ask(
            new GetSessionWithMessageQuery(
                $sessionUuid,
                $user->uuid,
                $request->is_after,
                $user->isAdmin
            )
        );

        return new SuccessResponse(
            $session->summary,
            array_map(
                fn(Message $m) => new Item($m->role, $m->text),
                $session->messages
            ),
        );
    }
}

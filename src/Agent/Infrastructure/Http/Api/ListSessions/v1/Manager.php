<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\ListSessions\v1;

use App\Agent\Application\UseCase\Session\Query\ListSessions\ListSessionsQuery;
use App\Agent\Application\UseCase\Session\Query\ListSessions\Out\ListSessionsItemView;
use App\Agent\Application\UseCase\Session\Query\ListSessions\Out\ListSessionsView;
use App\Agent\Infrastructure\Http\Api\ListSessions\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\ListSessions\v1\Out\Item;
use App\Agent\Infrastructure\Http\Api\ListSessions\v1\Out\SuccessResponse;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use App\Shared\Application\Service\PaginationUtils;
use App\User\Infrastructure\Security\AuthenticatedUserProviderInterface;

final readonly class Manager
{
    private const int PAGE_LIMIT = 10;

    public function __construct(
        private QueryBusInterface $queryBus,
        private AuthenticatedUserProviderInterface $userProvider,
    )
    {
    }

    public function list(Request $request): SuccessResponse
    {
        $user = $this->userProvider->get();
        $offset = PaginationUtils::calcOffset($request->page, self::PAGE_LIMIT);

        /** @var ListSessionsView $sessionsView */
        $sessionsView = $this->queryBus->ask(
            new ListSessionsQuery(
                $user->uuid,
                $user->isAdmin,
                $request->client,
                $offset,
                self::PAGE_LIMIT
            )
        );

        return new SuccessResponse(
            array_map(
                fn(ListSessionsItemView $s) => new Item($s->uuid, $s->summary),
                $sessionsView->items
            ),
            $sessionsView->total
        );
    }
}

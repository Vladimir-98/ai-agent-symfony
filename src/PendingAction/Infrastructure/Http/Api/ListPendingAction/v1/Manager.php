<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1;

use App\PendingAction\Application\UseCase\Query\ListPendingAction\ListPendingActionQuery;
use App\PendingAction\Application\UseCase\Query\ListPendingAction\Out\ListPendingActionItem;
use App\PendingAction\Application\UseCase\Query\ListPendingAction\Out\ListPendingActionView;
use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\In\Request;
use App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\Out\Item as ListActionItem;
use App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\Out\SuccessResponse;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use App\Shared\Application\Service\PaginationUtils;
use App\User\Infrastructure\Security\AuthenticatedUserProvider;

final readonly class Manager
{
    private const int PAGE_LIMIT = 10;

    public function __construct(
        private AuthenticatedUserProvider $authenticatedUserProvider,
        private QueryBusInterface $queryBus
    )
    {
    }

    public function list(Request $request): SuccessResponse
    {
        $user = $this->authenticatedUserProvider->get();
        $offset = PaginationUtils::calcOffset($request->page, self::PAGE_LIMIT);

        /** @var ListPendingActionView $query */
        $query = $this->queryBus->ask(
            new ListPendingActionQuery(
                userUuid: $user->uuid,
                isAdmin: $user->isAdmin,
                status: $request->status,
                offset: $offset,
                limit: self::PAGE_LIMIT
            )
        );

        return new SuccessResponse(
            array_map(
                fn(ListPendingActionItem $action): ListActionItem => new ListActionItem(
                    id: $action->id,
                    status: PendingActionStatus::from($action->status),
                    summary: $action->summary,
                ),
                $query->items
            ),
            $query->total
        );
    }
}

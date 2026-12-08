<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\ListSessions;

use App\Agent\Application\Port\Out\Client\ClientProviderInterface;
use App\Agent\Application\UseCase\Session\Query\ListSessions\Out\ListSessionsItemView;
use App\Agent\Application\UseCase\Session\Query\ListSessions\Out\ListSessionsView;
use App\Agent\Domain\Entity\ChatSession;
use App\Agent\Domain\Exception\ClientNotFoundException;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class ListSessionsQueryHandler
{
    public function __construct(
        private ChatSessionRepositoryInterface $chatSessionRepository,
        private ClientProviderInterface $clientProvider,
    )
    {
    }

    /**
     * @throws ClientNotFoundException
     */
    public function __invoke(ListSessionsQuery $query): ListSessionsView
    {
        $clientUuid = null;
        $userUuid = UserId::fromString($query->userUuid);

        if($query->clientUuid !== null) {
            $clientUuid = $this->clientProvider->getByUuid($query->clientUuid)->uuid;
            $clientUuid = ClientId::fromString($clientUuid);
        }

        $sessions = $this->chatSessionRepository
            ->findPaginatedByUser(
                $userUuid,
                $clientUuid,
                $query->isAdmin,
                $query->offset,
                $query->limit,
            );

        return new ListSessionsView(
            array_map(
                fn(ChatSession $s) => new ListSessionsItemView($s->getUuid()->value(), $s->getSummary()),
                $sessions['items']
            ),
            $sessions['total']
        );
    }
}

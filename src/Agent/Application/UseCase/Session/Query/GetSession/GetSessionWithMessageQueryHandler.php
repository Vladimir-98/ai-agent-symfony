<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Query\GetSession;

use App\Agent\Application\Runtime\Message;
use App\Agent\Application\UseCase\Session\Query\GetSession\Out\GetSessionWithMessageView;
use App\Agent\Domain\Entity\ChatMessage;
use App\Agent\Domain\Enum\Role;
use App\Agent\Domain\Exception\SessionNotFoundException;
use App\Agent\Domain\Repository\ChatSession\ChatMessageRepositoryInterface;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Загружает сессию, с сообщениями и предпочтениями клиента,
 * если указан isAfter, то берет больше чем summarizedUpToMessageId
 */
#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetSessionWithMessageQueryHandler
{
    public function __construct(
        private ChatSessionRepositoryInterface $sessionRepository,
        private ChatMessageRepositoryInterface $chatMessageRepository
    )
    {
    }

    /**
     * @throws SessionNotFoundException
     */
    public function __invoke(GetSessionWithMessageQuery $query): GetSessionWithMessageView
    {
        $session = $this->sessionRepository->findOneByUuidAndUser(
            SessionId::fromString($query->sessionUuid),
            UserId::fromString($query->userUuid),
            $query->isAdmin
        );

        if ($session === null) {
            throw new SessionNotFoundException();
        }

        $chatMessages = $this->chatMessageRepository->findBySessionUuid(
            $session->getUuid(),
            $query->isAfter ? $session->getSummarizedUpToMessageId() ?? 0 : null,
        );

        $messages = array_map(
            fn(ChatMessage $m) => $m->getRole() === Role::Assistant
                ? Message::assistant($m->getContent())
                : Message::user($m->getContent()),
            $chatMessages
        );

        return new GetSessionWithMessageView(
            summary: $session->getSummary(),
            messages: $messages,
            clientUuid: $session->getClient()?->value(),
        );
    }
}

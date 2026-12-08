<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime;

use App\Agent\Application\Port\Out\Client\ClientProviderInterface;
use App\Agent\Application\Port\Out\User\UserProviderInterface;
use App\Agent\Application\Prompt\SystemPromptBuilder;
use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Runtime\In\Session;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Tool\ToolRegistry;
use App\Agent\Application\UseCase\Session\Query\GetSession\GetSessionWithMessageQuery;
use App\Agent\Application\UseCase\Session\Query\GetSession\Out\GetSessionWithMessageView;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;

/**
 * Готовит контекст запроса к модели: история диалога плюс резюме,
 * вшитое в системную инструкцию как справочные данные.
 */
final readonly class LoopRequestFactory
{
    public function __construct(
        private QueryBusInterface $queryBus,
        private UserProviderInterface $userContextProvider,
        private ClientProviderInterface $clientProvider,
        private ToolRegistry $toolRegistry,
        private SystemPromptBuilder $promptBuilder
    )
    {
    }

    public function build(string $userUuid, string $message, string $sessionUuid): LoopRequest
    {
        /** @var GetSessionWithMessageView $session */
        $session = $this->queryBus->ask(new GetSessionWithMessageQuery($sessionUuid, $userUuid));

        $session = new Session(
            uuid: $sessionUuid,
            messages: [...$session->messages, Message::user($message)],
            summary: $session->summary,
            clientUuid: $session->clientUuid,
        );

        $user = $this->userContextProvider->getUserRoleData($userUuid);

        $user = new User(
            id: $user->id,
            uuid: $userUuid,
            allowedTools: $user->allowedTools,
            dailyBudget: $user->dailyBudget,
        );

        $preferences = [];

        $client = $session->clientUuid !== null
            ? $this->clientProvider->getByUuid($session->clientUuid)
            : null;

        if($client) {
            $preferences = ['clientUuid' => $client->uuid, ...($client?->preferences ?? []),];
        }

        $tools = $this->toolRegistry->definitions($user->allowedTools);
        $system = $this->promptBuilder->build($tools, $session->summary, $preferences);

        return new LoopRequest(
            user: $user,
            session: $session,
            tools: $tools,
            system: $system,
        );
    }
}

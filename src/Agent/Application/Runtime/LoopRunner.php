<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime;

use App\Agent\Application\Runtime\Out\LoopResponse;
use App\Agent\Application\UseCase\Session\Command\CompressChat\CompressChatHistoryCommand;
use App\Agent\Application\UseCase\Session\Command\CreateMessage\CreateMessageCommand;
use App\Agent\Domain\Enum\Role;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;

/**
 * Один ход диалога: контекст, цикл агента, сохранение, сжатие
 */
final readonly class LoopRunner
{
    public function __construct(
        private Loop $loop,
        private LoopRequestFactory $factory,
        private CommandBusInterface $commandBus,
    )
    {
    }

    public function ask(
        string $userUuid,
        string $message,
        string $sessionUuid,
    ): LoopResponse
    {
        $request = $this->factory->build($userUuid, $message, $sessionUuid);

        $this->commandBus->dispatch(
            new CreateMessageCommand(
                sessionUuid: $request->session->uuid,
                userUuid: $request->user->uuid,
                role: Role::User->value,
                content: $message
            )
        );

        $response = $this->loop->run($request);

        $this->commandBus->dispatch(
            new CreateMessageCommand(
                sessionUuid: $request->session->uuid,
                userUuid: $request->user->uuid,
                role: Role::Assistant->value,
                content: $response->text
            )
        );

        $this->commandBus->dispatch(
            new CompressChatHistoryCommand(
                sessionUuid: $sessionUuid,
                userUuid: $request->user->uuid
            )
        );

        return $response;
    }
}

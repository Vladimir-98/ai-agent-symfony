<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Adapter\In\Messenger;

use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class CommandBus implements CommandBusInterface
{
    public function __construct(
        #[Autowire(service: 'command.bus')]
        private MessageBusInterface $messageBus,
    )
    {
    }

    /**
     * @throws ExceptionInterface
     */
    public function dispatch(object $command): void
    {
        $this->messageBus->dispatch($command);
    }
}

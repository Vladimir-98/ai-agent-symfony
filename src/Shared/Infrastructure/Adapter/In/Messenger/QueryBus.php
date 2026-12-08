<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Adapter\In\Messenger;

use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

final class QueryBus implements QueryBusInterface
{
    use HandleTrait;

    public function __construct(
        #[Autowire(service: 'query.bus')]
        MessageBusInterface $messageBus
    )
    {
        $this->messageBus = $messageBus;
    }

    public function ask(object $query): mixed
    {
        return $this->handle($query);
    }
}

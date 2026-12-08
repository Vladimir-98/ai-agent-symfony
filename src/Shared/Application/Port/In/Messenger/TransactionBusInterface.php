<?php

declare(strict_types=1);

namespace App\Shared\Application\Port\In\Messenger;

interface TransactionBusInterface
{
    public function dispatch(object $command): void;
}

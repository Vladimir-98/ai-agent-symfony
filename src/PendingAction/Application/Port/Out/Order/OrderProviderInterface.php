<?php

declare(strict_types=1);

namespace App\PendingAction\Application\Port\Out\Order;

use App\PendingAction\Domain\Exception\NotProcessableException;

interface OrderProviderInterface
{
    /**
     * @throws NotProcessableException
     */
    public function create(OrderCreate $orderCreate): int;
}

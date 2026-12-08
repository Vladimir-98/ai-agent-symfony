<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Order;

interface OrderProviderInterface
{
    public function count(): int;
}

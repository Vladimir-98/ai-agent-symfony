<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\Order;

use App\Agent\Application\Port\Out\Order\OrderProviderInterface;
use App\Order\Domain\Repository\OrderRepositoryInterface;

final readonly class OrderAdapter implements OrderProviderInterface
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
    )
    {
    }

    public function count(): int
    {
        return $this->orderRepository->count();
    }
}

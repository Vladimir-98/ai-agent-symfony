<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Persistence\Doctrine;

use App\Order\Domain\Entity\Order;
use App\Order\Domain\Repository\OrderRepositoryInterface;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use Doctrine\DBAL\Exception;

class OrderRepository extends AbstractRepository implements OrderRepositoryInterface
{
    public function create(Order $order): int
    {
        return $this->store($order);
    }

    /**
     * @throws Exception
     */
    public function count(): int
    {
        return (int) $this->entityManager
            ->getConnection()
            ->fetchOne('SELECT COUNT(*) FROM "order"');
    }
}

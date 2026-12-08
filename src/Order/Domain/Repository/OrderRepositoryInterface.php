<?php

declare(strict_types=1);

namespace App\Order\Domain\Repository;

use App\Order\Domain\Entity\Order;
use Doctrine\DBAL\Exception;

interface OrderRepositoryInterface
{
    public function create(Order $order): int;

    /**
     * @throws Exception
     */
    public function count(): int;

}

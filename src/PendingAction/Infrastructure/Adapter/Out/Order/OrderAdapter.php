<?php

namespace App\PendingAction\Infrastructure\Adapter\Out\Order;

use App\Client\Domain\Repository\ClientRepositoryInterface;
use App\Order\Domain\Entity\Order;
use App\Order\Domain\Enum\OrderStatus;
use App\Order\Domain\Repository\OrderRepositoryInterface;
use App\PendingAction\Application\Port\Out\Order\OrderCreate;
use App\PendingAction\Application\Port\Out\Order\OrderProviderInterface;
use App\PendingAction\Domain\Exception\NotProcessableException;
use App\Property\Domain\Repository\Property\PropertyRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use DateTimeImmutable;

final readonly class OrderAdapter implements OrderProviderInterface
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private ClientRepositoryInterface $clientRepository,
        private PropertyRepositoryInterface $propertyRepository,
    )
    {
    }

    public function create(OrderCreate $orderCreate): int
    {
        $client = $this->clientRepository
            ->findByUuid(ClientId::fromString($orderCreate->clientUuid));

        if ($client === null) {
            throw new NotProcessableException();
        }

        $ids = array_values(array_unique($orderCreate->propertyIds));

        if ($ids === []) {
            throw new NotProcessableException();
        }

        $properties = $this->propertyRepository->findByIds($ids);

        if (count($properties) !== count($ids)) {
            throw new NotProcessableException();
        }

        $order = new Order()
            ->setClient($client)
            ->setStatus(OrderStatus::NEW)
            ->setCriteria(is_array($orderCreate->criteria) ? $orderCreate->criteria : [])
            ->setSummary($orderCreate->summary)
            ->setCreatedAt(new DateTimeImmutable());

        foreach ($properties as $property) {
            $order->addProperty($property);
        }

        return $this->orderRepository->create($order);
    }
}

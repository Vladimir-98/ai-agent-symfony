<?php

declare(strict_types=1);

namespace App\Client\Infrastructure\Persistence\Doctrine;

use App\Client\Domain\Entity\Client;
use App\Client\Domain\Repository\ClientRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;

class ClientRepository extends AbstractRepository implements ClientRepositoryInterface
{
    public function create(Client $client): int
    {
        return $this->store($client);
    }

    public function findByUuid(ClientId $uuid): ?Client
    {
        return $this->entityManager
            ->getRepository(Client::class)
            ->findOneBy(['uuid' => $uuid]);
    }
}

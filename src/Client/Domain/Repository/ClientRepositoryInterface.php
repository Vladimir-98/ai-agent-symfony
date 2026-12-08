<?php

declare(strict_types=1);

namespace App\Client\Domain\Repository;

use App\Client\Domain\Entity\Client;
use App\Shared\Domain\ValueObject\Client\ClientId;

interface ClientRepositoryInterface
{
    public function create(Client $client): int;

    public function findByUuid(ClientId $uuid): ?Client;
}

<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\Client;

use App\Agent\Application\Port\Out\Client\ClientProviderInterface;
use App\Agent\Application\Port\Out\Client\ClientView;
use App\Agent\Domain\Exception\ClientNotFoundException;
use App\Client\Domain\Repository\ClientRepositoryInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;

final readonly class ClientAdapter implements ClientProviderInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository
    )
    {
    }

    public function getByUuid(string $uuid): ClientView
    {
        $client = $this->clientRepository->findByUuid(ClientId::fromString($uuid))
            ?? throw new ClientNotFoundException();

        return new ClientView(
            uuid: $client->getUuid()->value(),
            preferences: $client->getPreferences()
        );
    }
}

<?php

namespace App\Agent\Application\Port\Out\Client;

use App\Agent\Domain\Exception\ClientNotFoundException;

interface ClientProviderInterface
{
    /**
     * @throws ClientNotFoundException
     */
    public function getByUuid(string $uuid): ClientView;
}

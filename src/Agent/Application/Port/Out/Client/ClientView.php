<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Client;

final readonly class ClientView
{
    public function __construct(
        public string $uuid,
        public ?array $preferences,
    )
    {
    }
}

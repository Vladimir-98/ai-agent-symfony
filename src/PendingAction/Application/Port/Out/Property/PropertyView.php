<?php

declare(strict_types=1);

namespace App\PendingAction\Application\Port\Out\Property;

final readonly class PropertyView
{
    public function __construct(public string $uuid)
    {
    }
}

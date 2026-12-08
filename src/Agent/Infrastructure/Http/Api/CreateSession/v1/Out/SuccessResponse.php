<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\CreateSession\v1\Out;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Create Session Response')]
final readonly class SuccessResponse
{
    public function __construct(
        #[OA\Property(
            description: 'UUID созданной сессии',
            format: 'uuid',
            example: '7c9e6679-7425-40de-944b-e07fc1f90ae7',
        )]
        public string $uuid,
    )
    {
    }
}

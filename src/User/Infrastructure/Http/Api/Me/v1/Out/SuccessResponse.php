<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Me\v1\Out;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Account Response')]
final readonly class SuccessResponse
{
    public function __construct(
        #[OA\Property(
            description: 'UUID пользователя',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000',
        )]
        public string $uuid,
        #[OA\Property(
            description: 'Email пользователя',
            format: 'email',
            example: 'user@example.com',
        )]
        public string $email,
        #[OA\Property(
            description: 'Дневной бюджет пользователя',
            format: 'float',
            example: 10.5,
        )]
        public float $daily_budget,
    )
    {
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\ListSessions\v1\Out;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Session List Item')]
final readonly class Item
{
    public function __construct(
        #[OA\Property(
            description: 'UUID сессии',
            format: 'uuid',
            example: '01939c7e-8f3a-7b21-9c4d-5e6f7a8b9c0d',
        )]
        public string $uuid,

        #[OA\Property(
            description: 'Краткое содержание сессии. Может быть null.',
            example: 'Пользователь уточняет статус своего заказа.',
            nullable: true,
        )]
        public ?string $summary,
    )
    {
    }
}

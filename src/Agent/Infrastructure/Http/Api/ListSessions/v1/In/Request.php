<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\ListSessions\v1\In;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Sessions List Request')]
final readonly class Request
{
    public function __construct(
        #[OA\Property(
            description: 'Номер страницы. Начинается с 1.',
            example: 1,
            default: 1,
            minimum: 1,
        )]
        #[Assert\Positive]
        public int $page = 1,

        #[OA\Property(
            description: 'Необязательный UUID клиента для фильтрации сессий',
            format: 'uuid',
            example: '550e8400-e29b-41d4-a716-446655440000',
            nullable: true,
        )]
        #[Assert\Uuid]
        #[Assert\NotBlank(allowNull: true)]
        public ?string $client = null,
    )
    {
    }
}

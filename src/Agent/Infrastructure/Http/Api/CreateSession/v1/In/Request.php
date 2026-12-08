<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\CreateSession\v1\In;

use OpenApi\Attributes\Property;
use OpenApi\Attributes\Schema;
use Symfony\Component\Validator\Constraints as Assert;

#[Schema(title: 'Create Session Request')]
final readonly class Request
{
    public function __construct(
        #[Property(
            description: 'Необязательный UUID клиента',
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

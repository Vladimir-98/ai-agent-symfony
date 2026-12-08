<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Response;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Error Response')]
final readonly class ErrorResponse
{
    public function __construct(
        #[OA\Property(
            description: 'Человекочитаемое описание ошибки',
            example: 'Произошла ошибка при обработке запроса.',
        )]
        public string $message
    )
    {
    }
}

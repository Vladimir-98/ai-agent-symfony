<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Response;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Error Validation Detail')]
final readonly class ErrorValidationDetail
{
    public function __construct(
        #[OA\Property(
            description: 'Имя поля, не прошедшего валидацию',
            example: 'example',
        )]
        public string $field,
        #[OA\Property(
            description: 'Причина ошибки',
            example: 'Значение не является корректным.',
        )]
        public string $message,
    ) {
    }
}

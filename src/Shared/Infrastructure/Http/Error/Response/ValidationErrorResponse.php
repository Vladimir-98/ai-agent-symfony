<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Response;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Validation Error Response')]
final readonly class ValidationErrorResponse
{
    /**
     * @param list<ErrorValidationDetail> $details
     */
    public function __construct(
        #[OA\Property(
            description: 'Общее описание ошибки валидации',
            example: 'Ошибка валидации.',
        )]
        public string $message,
        #[OA\Property(
            description: 'Список ошибок по полям запроса',
            type: 'array',
            items: new OA\Items(ref: new Model(type: ErrorValidationDetail::class)),
        )]
        public array $details,
    )
    {
    }
}

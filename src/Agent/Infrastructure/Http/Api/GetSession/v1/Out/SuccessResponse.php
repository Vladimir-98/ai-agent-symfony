<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\GetSession\v1\Out;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Session Response')]
final readonly class SuccessResponse
{
    /**
     * @param list<Item> $messages
     */
    public function __construct(
        #[OA\Property(
            description: 'Краткое содержание сессии. Может быть null.',
            example: 'Пользователь интересуется квартирами в Сочи.',
            nullable: true,
        )]
        public ?string $summary,

        #[OA\Property(
            description: 'Список сообщений сессии',
            type: 'array',
            items: new OA\Items(ref: new Model(type: Item::class)),
        )]
        public array $messages,
    )
    {
    }
}

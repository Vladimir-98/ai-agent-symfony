<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\ListSessions\v1\Out;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Sessions List Response')]
final readonly class SuccessResponse
{
    /**
     * @param list<Item> $items
     */
    public function __construct(
        #[OA\Property(
            description: 'Список сессий на текущей странице',
            type: 'array',
            items: new OA\Items(ref: new Model(type: Item::class)),
        )]
        public array $items,

        #[OA\Property(
            description: 'Общее количество сессий с учётом фильтра',
            example: 42,
            minimum: 0,
        )]
        public int $total,
    )
    {
    }
}

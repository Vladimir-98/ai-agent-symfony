<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\Out;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Pending Actions Response')]
final readonly class SuccessResponse
{
    /**
     * @param list<Item> $items
     */
    public function __construct(
        #[OA\Property(
            description: 'Список ожидающих действий на текущей странице',
            type: 'array',
            items: new OA\Items(ref: new Model(type: Item::class)),
        )]
        public array $items,

        #[OA\Property(
            description: 'Общее количество действий с учётом фильтра',
            example: 42,
            minimum: 0,
        )]
        public int $total,
    )
    {
    }
}

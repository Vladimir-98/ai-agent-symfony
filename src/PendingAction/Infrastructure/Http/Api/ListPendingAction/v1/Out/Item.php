<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\Out;

use App\PendingAction\Domain\Enum\PendingActionStatus;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Pending Action List Item')]
final readonly class Item
{
    public function __construct(
        #[OA\Property(
            description: 'Идентификатор действия',
            example: 15,
            minimum: 1,
        )]
        public int $id,

        #[OA\Property(description: 'Статус действия')]
        public PendingActionStatus $status,

        #[OA\Property(
            description: 'Краткое описание действия. Может быть null.',
            example: 'Требуется подтвердить отмену заказа.',
            nullable: true,
        )]
        public ?string $summary,
    ) {
    }
}

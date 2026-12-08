<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\In;

use App\PendingAction\Domain\Enum\PendingActionStatus;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Pending Actions Request')]
final readonly class Request
{
    public function __construct(
        #[OA\Property(
            description: 'Необязательный фильтр по статусу действия',
            type: 'string',
            nullable: true,
            enum: PendingActionStatus::class,
        )]
        #[Assert\Choice(callback: [self::class, 'getStatuses'])]
        public ?string $status = null,

        #[OA\Property(
            description: 'Номер страницы. Начинается с 1.',
            example: 1,
            default: 1,
            minimum: 1,
        )]
        #[Assert\Positive]
        public int $page = 1,
    )
    {
    }

    /**
     * @return list<string>
     */
    public static function getStatuses(): array
    {
        return array_column(PendingActionStatus::cases(), 'value');
    }
}

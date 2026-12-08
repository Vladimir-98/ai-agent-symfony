<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\Approve\v1\In;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Approve Pending Action Request')]
final readonly class Request
{
    public function __construct(
        #[OA\Property(
            description: 'Идентификатор действия, ожидающего подтверждения',
            example: 15,
            minimum: 1,
        )]
        #[Assert\Positive]
        public int $id,
    )
    {
    }
}

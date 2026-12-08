<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\GetSession\v1\In;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Get Session Request')]
final readonly class Request
{
    public function __construct(
        #[OA\Property(
            description: 'Признак выборки "после". Если параметр не передан, используется false.',
            example: false,
            default: false,
        )]
        #[Assert\Type(type: 'bool')]
        public bool $is_after = false,
    )
    {
    }
}

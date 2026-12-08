<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\SendMessage\v1\Out;

use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Send Message Response')]
final readonly class SuccessResponse
{
    public function __construct(
        #[OA\Property(
            description: 'Ответ агента на отправленное сообщение',
            example: '[id 70] Краснодар, ЧМР, 1-комнатная, 46.2 м², 5/12 этаж — 5 409 835 руб...',
        )]
        public string $answer,
    )
    {
    }
}

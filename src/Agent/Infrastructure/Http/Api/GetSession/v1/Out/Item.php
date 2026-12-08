<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\GetSession\v1\Out;

use App\Agent\Domain\Enum\Role;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Session Message')]
final readonly class Item
{
    public function __construct(
        #[OA\Property(
            description: 'Роль автора сообщения',
            example: 'user',
        )]
        public Role $role,

        #[OA\Property(
            description: 'Текст сообщения. Может быть пустой строкой.',
            example: 'Найди однокомнатные квартиры в Сочи до 30 млн?',
            default: '',
        )]
        public string $text = '',
    )
    {
    }
}

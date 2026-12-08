<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\SendMessage\v1\In;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(title: 'Send Message Request')]
final readonly class Request
{
    public function __construct(
        #[OA\Property(
            description: 'Текст сообщения для агента. Не может быть пустым или состоять только из пробелов.',
            example: 'Найди все квартиры в Краснодаре?',
            maxLength: 4000,
            minLength: 1,
        )]
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 4000)]
        public string $message,
    )
    {
    }
}

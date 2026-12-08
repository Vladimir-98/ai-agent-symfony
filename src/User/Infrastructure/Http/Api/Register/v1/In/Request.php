<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Register\v1\In;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    title: 'Register Request',
    required: ['name', 'email', 'password', 'confirmPassword'],
)]
final readonly class Request
{
    public function __construct(
        #[OA\Property(description: 'Имя пользователя', example: 'Иван')]
        #[Assert\NotBlank]
        public string $name = '',

        #[OA\Property(description: 'Email пользователя', format: 'email', example: 'user@example.com')]
        #[Assert\NotBlank]
        #[Assert\Email]
        public string $email = '',

        #[OA\Property(
            description: 'Пароль, минимум 8 символов',
            format: 'password',
            writeOnly: true,
            example: 'your-password',
            minLength: 8,
        )]
        #[Assert\NotBlank]
        #[Assert\Length(min: 8)]
        public string $password = '',

        #[OA\Property(
            description: 'Повтор пароля. Должен совпадать с полем password.',
            format: 'password',
            writeOnly: true,
            example: 'your-password',
        )]
        #[Assert\NotBlank]
        #[Assert\EqualTo(propertyPath: 'password', message: 'This value should be equal to password field')]
        public string $confirmPassword = '',
    )
    {
    }
}

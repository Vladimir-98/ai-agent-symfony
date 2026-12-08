<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Register\v1;

use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use App\User\Domain\Exception\UserAlreadyExistsException;
use App\User\Infrastructure\Http\Api\Register\v1\In\Request;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[AsController]
#[OA\Tag(name: 'Auth')]
#[OA\Post(
    description: 'Регистрирует нового пользователя и возвращает пару токенов.',
    summary: 'Регистрация аккаунта',
    security: [],
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Пользователь успешно зарегистрирован.',
    content: new OA\JsonContent(
        properties: [
            new OA\Property(
                property: 'token',
                description: 'JWT-токен доступа',
                type: 'string',
                example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...',
            ),
            new OA\Property(
                property: 'refresh_token',
                description: 'Токен для обновления пары токенов',
                type: 'string',
                example: 'def50200a1b2c3d4e5f6...',
            ),
        ],
    ),
)]
#[OA\Response(
    response: Response::HTTP_CONFLICT,
    description: UserAlreadyExistsException::MESSAGE,
    content: new Model(type: ErrorResponse::class),
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    content: new Model(type: ErrorResponse::class),
)]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    #[Route(path: '/api/v1/auth/register', methods: ['POST'])]
    public function register(#[MapRequestPayload] Request $request): Response
    {
        return $this->manager->register($request);
    }
}

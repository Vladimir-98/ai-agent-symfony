<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Api\Me\v1;

use App\User\Infrastructure\Http\Api\Me\v1\Out\SuccessResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[AsController]
#[OA\Tag('Auth')]
#[OA\Get(
    description: 'Возвращает данные текущего аутентифицированного пользователя.',
    summary: 'Получение данных аккаунта',
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Данные аккаунта успешно получены.',
    attachables: [new Model(type: SuccessResponse::class)],
)]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    #[Route(path: '/api/v1/auth/me', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        return new JsonResponse($this->manager->get());
    }
}

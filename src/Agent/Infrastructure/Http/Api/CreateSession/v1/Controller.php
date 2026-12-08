<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\CreateSession\v1;

use App\Agent\Domain\Exception\ClientNotFoundException;
use App\Agent\Infrastructure\Http\Api\CreateSession\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\CreateSession\v1\Out\SuccessResponse;
use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
#[OA\Tag(name: 'Agent')]
#[OA\Post(
    description: 'Создаёт новую сессию агента. '
    . 'Можно привязать существующего клиента, передав его UUID.',
    summary: 'Создание сессии',
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Сессия успешно создана.',
    attachables: [new Model(type: SuccessResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_NOT_FOUND,
    description: ClientNotFoundException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    attachables: [new Model(type: ValidationErrorResponse::class)],
)]
#[Route(path: '/api/v1/agent/sessions', methods: ['POST'])]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    public function __invoke(#[MapRequestPayload] Request $request): JsonResponse
    {
        return new JsonResponse($this->manager->create($request));
    }
}

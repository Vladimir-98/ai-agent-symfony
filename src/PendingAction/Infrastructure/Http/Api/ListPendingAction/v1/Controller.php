<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1;

use App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\In\Request;
use App\PendingAction\Infrastructure\Http\Api\ListPendingAction\v1\Out\SuccessResponse;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[AsController]
#[OA\Tag(name: 'Pending actions')]
#[OA\Get(
    description: 'Возвращает список действий, ожидающих решения.',
    summary: 'Получение списка ожидающих действий',
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Список ожидающих действий успешно получен.',
    attachables: [new Model(type: SuccessResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    attachables: [new Model(type: ValidationErrorResponse::class)],
)]
#[Route(path: '/api/v1/pending-actions', methods: ['GET'])]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    public function __invoke(#[MapQueryString] Request $request): JsonResponse
    {
        return new JsonResponse($this->manager->list($request));
    }
}

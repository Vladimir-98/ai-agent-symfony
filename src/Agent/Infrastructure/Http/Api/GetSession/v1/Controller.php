<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\GetSession\v1;

use App\Agent\Domain\Exception\SessionNotFoundException;
use App\Agent\Infrastructure\Http\Api\GetSession\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\GetSession\v1\Out\SuccessResponse;
use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[AsController]
#[OA\Tag(name: 'Agent')]
#[OA\Get(
    description: 'Возвращает сессию агента вместе с её сообщениями по UUID сессии.',
    summary: 'Получение сессии с сообщениями',
)]
#[OA\Parameter(
    name: 'uuid',
    description: 'UUID сессии (версия 7)',
    in: 'path',
    required: true,
    schema: new OA\Schema(type: 'string', format: 'uuid'),
    example: '01939c7e-8f3a-7b21-9c4d-5e6f7a8b9c0d',
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Сессия с сообщениями успешно получена.',
    attachables: [new Model(type: SuccessResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_NOT_FOUND,
    description: SessionNotFoundException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    attachables: [new Model(type: ValidationErrorResponse::class)],
)]
#[Route(path: '/api/v1/agent/sessions/{uuid}', requirements: ['uuid' => Requirement::UUID_V7], methods: ['GET'])]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    public function __invoke(string $uuid, #[MapQueryString] Request $request): JsonResponse
    {
        return new JsonResponse($this->manager->get($uuid, $request));
    }
}

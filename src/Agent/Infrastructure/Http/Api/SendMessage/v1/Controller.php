<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Http\Api\SendMessage\v1;

use App\Agent\Application\Exception\Runtime\AgentRuntimeException;
use App\Agent\Domain\Exception\SessionNotFoundException;
use App\Agent\Infrastructure\Http\Api\SendMessage\v1\In\Request;
use App\Agent\Infrastructure\Http\Api\SendMessage\v1\Out\SuccessResponse;
use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[AsController]
#[OA\Tag(name: 'Agent')]
#[OA\Post(
    description: 'Отправляет сообщение в существующую сессию агента.',
    summary: 'Отправка сообщения в сессию',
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
    description: 'Сообщение отправлено в сессию агента.',
    attachables: [new Model(type: SuccessResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_NOT_FOUND,
    description: SessionNotFoundException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_SERVICE_UNAVAILABLE,
    description: AgentRuntimeException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    attachables: [new Model(type: ValidationErrorResponse::class)],
)]
#[Route(
    path: '/api/v1/agent/sessions/{uuid}/messages',
    requirements: ['uuid' => Requirement::UUID_V7],
    methods: ['POST'],
)]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    public function __invoke(string $uuid, #[MapRequestPayload] Request $request): JsonResponse
    {
        return new JsonResponse($this->manager->send($uuid, $request));
    }
}

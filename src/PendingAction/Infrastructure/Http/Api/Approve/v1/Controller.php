<?php

declare(strict_types=1);

namespace App\PendingAction\Infrastructure\Http\Api\Approve\v1;

use App\PendingAction\Domain\Exception\NotFoundException;
use App\PendingAction\Domain\Exception\NotProcessableException;
use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use App\PendingAction\Infrastructure\Http\Api\Approve\v1\In\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
#[OA\Tag(name: 'Pending actions')]
#[OA\Post(
    description: 'Подтверждает действие, ожидающее решения.',
    summary: 'Подтверждение ожидающего действия',
)]
#[OA\Response(
    response: Response::HTTP_NO_CONTENT,
    description: 'Действие успешно подтверждено.',
)]
#[OA\Response(
    response: Response::HTTP_NOT_FOUND,
    description: NotFoundException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_CONFLICT,
    description: NotProcessableException::MESSAGE,
    attachables: [new Model(type: ErrorResponse::class)],
)]
#[OA\Response(
    response: Response::HTTP_UNPROCESSABLE_ENTITY,
    description: 'Ошибка валидации.',
    attachables: [new Model(type: ValidationErrorResponse::class)],
)]
#[Route(path: '/api/v1/pending-actions/approve', methods: ['POST'])]
final readonly class Controller
{
    public function __construct(private Manager $manager)
    {
    }

    public function __invoke(#[MapRequestPayload] Request $request): Response
    {
        $this->manager->approve($request);
        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}

<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Listener;

use App\Shared\Infrastructure\Http\Error\Response\ErrorValidationDetail;
use App\Shared\Infrastructure\Http\Error\Response\ValidationErrorResponse;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 15)]
final readonly class ValidationExceptionListener
{
    public function __construct(
        private SerializerInterface $serializer
    )
    {
    }

    /**
     * @throws ExceptionInterface
     */
    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();
        $prev = $event->getThrowable()->getPrevious();

        if (!$prev instanceof ValidationFailedException) return;

        $data = $this->serializer->serialize(
            new ValidationErrorResponse(
                message: $throwable->getMessage(),
                details: $this->formatDetails($prev->getViolations())
            ),
            JsonEncoder::FORMAT
        );

        $event->setResponse(
            new JsonResponse($data, Response::HTTP_UNPROCESSABLE_ENTITY, [], true)
        );
    }

    /**
     * @return list<ErrorValidationDetail>
     */
    private function formatDetails(ConstraintViolationListInterface $violations): array
    {
        $details = [];

        /** @var ConstraintViolationInterface $violation */
        foreach ($violations as $violation) {
            $details[] = new ErrorValidationDetail($violation->getPropertyPath(), $violation->getMessage());
        }

        return $details;
    }
}

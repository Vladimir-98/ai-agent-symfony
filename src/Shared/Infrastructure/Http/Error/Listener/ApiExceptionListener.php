<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Listener;

use App\Shared\Infrastructure\Http\Error\Exception\Exception;
use App\Shared\Infrastructure\Http\Error\Exception\ExceptionRegistry;
use App\Shared\Infrastructure\Http\Error\Response\ErrorResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Throwable;

#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 10)]
final readonly class ApiExceptionListener
{
    public function __construct(
        private ExceptionRegistry $exceptionRegistry,
        private LoggerInterface $logger,
        private SerializerInterface $serializer
    )
    {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();

        if ($this->isSecurityException($throwable)) return;

        $exception = $this->exceptionRegistry->resolve($throwable::class)
            ?? Exception::fromCode(Response::HTTP_INTERNAL_SERVER_ERROR);

        if ($exception->getCode() >= Response::HTTP_INTERNAL_SERVER_ERROR || $exception->isLoggable()) {
            $this->logger->error('API EXCEPTION LISTENER: ' . $throwable->getMessage(), [
                'trace' => $throwable->getTraceAsString(),
                'previous' => $throwable->getPrevious() !== null ? $throwable->getPrevious()->getMessage() : '',
            ]);
        }

        $message = $exception->isHidden()
            ? Response::$statusTexts[$exception->getCode()]
            : $throwable->getMessage();


        $data = $this->serializer->serialize(
            new ErrorResponse(message: $message), JsonEncoder::FORMAT
        );

        $event->setResponse(new JsonResponse($data, $exception->getCode(), [], true));
    }

    private function isSecurityException(Throwable $throwable): bool
    {
        return $throwable instanceof AuthenticationException;
    }
}

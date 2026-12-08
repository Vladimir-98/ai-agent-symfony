<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Adapter\In\Messenger\Middleware;

use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

/**
 * Разворачивает HandlerFailedException, чтобы вызывающий код получал исходное исключение handler.
 */
final readonly class UnwrapHandlerFailedMiddleware implements MiddlewareInterface
{
    public function __construct(
        private LoggerInterface $logger,
    )
    {
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        try {
            return $stack->next()->handle($envelope, $stack);
        } catch (HandlerFailedException $e) {
            $wrapped = $e->getWrappedExceptions();

            if (count($wrapped) === 1) {
                throw reset($wrapped);
            }
            $this->logger->error('BUS: ' . $e->getMessage());
            throw $e;
        }
    }
}

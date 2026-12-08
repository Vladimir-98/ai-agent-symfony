<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Http\Error\Exception;

use InvalidArgumentException;

final class ExceptionRegistry
{
    /**
     * @var list<Exception> $exceptions
     */
    public function __construct(
        private array $exceptions
    )
    {
        foreach ($exceptions as $class => $exception) {

            if (empty($exception['code'])) {
                throw new InvalidArgumentException('code is mandatory for class'.$class);
            }

            $this->addException(
                (string)$class,
                $exception['code'],
                $exception['hidden'] ?? true,
                $exception['loggable'] ?? false
            );
        }
    }

    public function resolve(string $throwableClass): ?Exception
    {
        $foundException = null;

        foreach ($this->exceptions as $class => $exception) {

            if ($throwableClass === $class || is_subclass_of($throwableClass, (string)$class)) {
                $foundException = $exception;
                break;
            }
        }

        return $foundException;
    }

    private function addException(string $class, int $code, bool $hidden, bool $loggable): void
    {
        $this->exceptions[$class] = new Exception($code, $hidden, $loggable);
    }
}

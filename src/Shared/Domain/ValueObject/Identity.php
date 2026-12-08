<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Symfony\Component\Uid\Uuid;

/**
 * Идентичность (Identity) объекта: обёртка над UUID из symfony/uid.
 * Базовый класс для типизированных ID: UserId, ClientId и т.д.
 */
abstract readonly class Identity implements \Stringable
{
    private Uuid $uuid;

    final public function __construct(string $value)
    {
        if (!Uuid::isValid($value)) {
            throw new \InvalidArgumentException(
                sprintf('<%s> does not allow the value <%s>.', static::class, $value)
            );
        }

        $this->uuid = Uuid::fromString($value);
    }

    /** Новый ID (UUIDv7). */
    public static function next(): static
    {
        return new static(Uuid::v7()->toRfc4122());
    }

    public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function value(): string
    {
        return $this->uuid->toRfc4122();
    }

    public function equals(self $other): bool
    {
        return static::class === $other::class && $this->uuid->equals($other->uuid);
    }

    public function __toString(): string
    {
        return $this->value();
    }
}

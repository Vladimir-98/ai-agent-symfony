<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Type;

use App\Shared\Domain\ValueObject\Identity;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\GuidType;

/**
 * Базовый Doctrine-тип для всех Identity
 */
abstract class IdentityType extends GuidType
{
    /** @return class-string<Identity> */
    abstract protected function identityClass(): string;

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Identity
    {
        if ($value === null || $value === '') {
            return null;
        }

        $class = $this->identityClass();

        return $class::fromString((string)$value);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if ($value === null) {
            return null;
        }

        $class = $this->identityClass();

        if (!$value instanceof Identity || $value::class !== $class) {
            throw InvalidType::new($value, static::class, ['null', $class]);
        }

        return $value->value();
    }
}

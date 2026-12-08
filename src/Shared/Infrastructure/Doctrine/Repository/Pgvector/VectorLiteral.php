<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Repository\Pgvector;

/**
 * Преобразует массив float в строковый литерал pgvector: [0.1,0.2,...].
 */
final class VectorLiteral
{
    /**
     * @param list<float|int> $embedding
     */
    public static function from(array $embedding): string
    {
        return '[' . implode(',', array_map(
                static fn(float|int $value): string => (string)$value,
                $embedding,
            )) . ']';
    }
}

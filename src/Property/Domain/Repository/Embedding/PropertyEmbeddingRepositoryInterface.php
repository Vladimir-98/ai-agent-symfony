<?php

declare(strict_types=1);

namespace App\Property\Domain\Repository\Embedding;

use Doctrine\DBAL\Exception;

interface PropertyEmbeddingRepositoryInterface
{
    const float SIMILARITY_MAX_DISTANCE = 0.31;

    /**
     * Сохраняет эмбеддинг объекта или обновляет существующую запись.
     *
     * @param int $propertyId
     * @param list<float> $embedding
     * @param string $contentHash
     *
     * @throws Exception
     */
    public function save(int $propertyId, array $embedding, string $contentHash): void;

    /**
     * Сохраняет или обновляет эмбеддинги нескольких объектов недвижимости.
     *
     * @param list<array{
     *     propertyId: int,
     *     embedding: list<float>,
     *     contentHash: string
     * }> $items
     *
     * @throws Exception
     */
    public function saveBatch(array $items): void;

    /**
     * Возвращает хеш текста ранее проиндексированного объекта недвижимости.
     *
     * @param int $propertyId
     *
     * @throws Exception
     */
    public function getContentHash(int $propertyId): ?string;

    /**
     * Находит идентификаторы объектов недвижимости, наиболее похожих на заданный эмбеддинг.
     *
     * @param list<float> $embedding
     * @return list<int>
     *
     * @throws Exception
     */
    public function findSimilar(array $embedding, int $limit = 10): array;
}

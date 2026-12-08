<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\Knowledge;

use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeItem;
use App\Agent\Domain\Exception\RepositoryException;

interface KnowledgeChunkRepositoryInterface
{
    /**
     * @return array<string, int> hash => id чанка для одного файла
     * @throws RepositoryException
     */
    public function findHashesBySource(string $source): array;

    /**
     * В одной транзакции удаляет устаревшие чанки и добавляет новые вместе с векторами.
     *
     * @param list<int> $removeIds
     * @param list<array{heading: string, content: string, hash: string, embedding: list<float>}> $newChunks
     * @throws RepositoryException
     */
    public function sync(string $source, string $title, array $removeIds, array $newChunks): void;

    /**
     * Удаляет чанки файлов, которых больше нет на диске.
     *
     * @param list<string> $sources
     * @throws RepositoryException
     */
    public function removeExceptSources(array $sources): int;

    /**
     * @param list<array> $embedding
     * @return list<SearchKnowledgeItem> от ближайшего к дальнему
     * @throws RepositoryException
     */
    public function findNearest(array $embedding, int $limit): array;
}

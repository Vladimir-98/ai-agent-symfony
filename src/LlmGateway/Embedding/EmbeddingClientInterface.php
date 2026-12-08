<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding;

use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\LlmGateway\Embedding\Out\EmbeddingResponse;
use App\LlmGateway\Exception\LlmException;

/**
 * Создание векторных представлений текста.
 */
interface EmbeddingClientInterface
{
    /**
     * Название клиента эмбеддингов.
     */
    public function getName(): string;

    /**
     * Преобразует текст в эмбеддинг.
     *
     * @throws LlmException
     */
    public function embed(EmbeddingRequest $request): EmbeddingResponse;

    /**
     * Создаёт эмбеддинги для нескольких текстов.
     *
     * @param list<EmbeddingRequest> $requests
     * @return list<EmbeddingResponse>
     * @throws LlmException
     */
    public function embedBatch(array $requests): array;
}

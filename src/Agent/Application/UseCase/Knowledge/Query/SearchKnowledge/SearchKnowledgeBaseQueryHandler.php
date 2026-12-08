<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge;

use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeItem;
use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeView;
use App\Agent\Domain\Repository\Knowledge\KnowledgeChunkRepositoryInterface;
use App\LlmGateway\Embedding\EmbeddingClientInterface;
use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Ищет фрагменты базы знаний по смыслу: эмбеддит запрос, берёт ближайшие чанки
 * из репозитория и отсекает слишком далёкие по порогу maxDistance.
 */
#[AsMessageHandler(bus: 'query.bus')]
final readonly class SearchKnowledgeBaseQueryHandler
{
    public function __construct(
        private EmbeddingClientInterface $embeddingLlm,
        private KnowledgeChunkRepositoryInterface $chunkRepository,
        private float $maxDistance = 0.5,
    )
    {
    }

    public function __invoke(SearchKnowledgeBaseQuery $query): SearchKnowledgeView
    {
        $embedding = $this->embeddingLlm
            ->embed(new EmbeddingRequest($query->text, EmbeddingPurpose::QUERY))
            ->embedding;

        $chunks = $this->chunkRepository->findNearest($embedding, $query->limit);

        $hits = array_values(
            array_filter($chunks, fn(SearchKnowledgeItem $h): bool => $h->distance <= $this->maxDistance)
        );

        return new SearchKnowledgeView($hits, count($hits));
    }
}

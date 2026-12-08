<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Command\ReindexKnowledge;

use App\Agent\Application\Port\Out\Knowledge\KnowledgeDocumentProviderInterface;
use App\Agent\Application\UseCase\Knowledge\Service\DocumentChunker;
use App\Agent\Domain\Exception\RepositoryException;
use App\Agent\Domain\Repository\Knowledge\KnowledgeChunkRepositoryInterface;
use App\LlmGateway\Embedding\EmbeddingClientInterface;
use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\LlmGateway\Exception\LlmException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Пересобирает индекс базы знаний. Идемпотентен: чанки с тем же хешем не пересчитываются,
 * исчезнувшие чанки и удалённые файлы убираются из индекса.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class ReindexKnowledgeCommandHandler
{
    private const int EMBEDDING_BATCH_SIZE = 100;

    public function __construct(
        private DocumentChunker $chunker,
        private EmbeddingClientInterface $embeddingLlm,
        private KnowledgeChunkRepositoryInterface $chunkRepository,
        private KnowledgeDocumentProviderInterface $documentProvider,
        private LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws RepositoryException
     * @throws LlmException
     */
    public function __invoke(ReindexKnowledgeCommand $command): void
    {
        $sources = [];
        $added = $removed = 0;
        foreach ($this->documentProvider->provide() as $document) {
            $sources[] = $document->source;
            [$a, $r] = $this->indexFile($document->source, $document->content);
            $added += $a;
            $removed += $r;
        }

        $removed += $this->chunkRepository->removeExceptSources($sources);

        $this->logger->info('Knowledge reindexed', ['added' => $added, 'removed' => $removed]);
    }

    /**
     * @return array{0: int, 1: int} [добавлено, удалено]
     */
    private function indexFile(string $source, string $context): array
    {
        $title = preg_match('/^#\s+(.+)$/m', $context, $m) ? trim($m[1]) : $source;
        $body = preg_replace('/^#\s+.+\R?/m', '', $context, 1);

        $wanted = [];
        foreach ($this->chunker->chunk($body, $title) as $chunk) {
            // В эмбеддинг идёт текст с заголовками, в БД лежит чистый content.
            $text = "$title\n{$chunk['heading']}\n\n{$chunk['content']}";
            $hash = hash('sha256', $text);
            $wanted[$hash] = $chunk + ['text' => $text, 'hash' => $hash];
        }

        $existing = $this->chunkRepository->findHashesBySource($source);
        $toAdd = array_diff_key($wanted, $existing);
        $toRemove = array_diff_key($existing, $wanted);

        // Запросы к провайдеру идут до транзакции, которую откроет репозиторий.
        $newChunks = [];
        foreach (array_chunk($toAdd, self::EMBEDDING_BATCH_SIZE) as $batch) {

            $responses = $this->embeddingLlm->embedBatch(array_map(
                static fn(array $chunk): EmbeddingRequest => new EmbeddingRequest(
                    text: $chunk['text'],
                    purpose: EmbeddingPurpose::DOCUMENT,
                ),
                $batch,
            ));

            foreach ($batch as $index => $chunk) {
                $newChunks[] = [
                    'heading' => $chunk['heading'],
                    'content' => $chunk['content'],
                    'hash' => $chunk['hash'],
                    'embedding' => $responses[$index]->embedding,
                ];
            }
        }

        $this->chunkRepository->sync($source, $title, array_values($toRemove), $newChunks);

        return [count($toAdd), count($toRemove)];
    }
}

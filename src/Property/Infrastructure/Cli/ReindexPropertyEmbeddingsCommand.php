<?php

declare(strict_types=1);

namespace App\Property\Infrastructure\Cli;

use App\LlmGateway\Embedding\EmbeddingClientInterface;
use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\Property\Domain\Repository\Embedding\PropertyEmbeddingRepositoryInterface;
use App\Property\Domain\Repository\Property\PropertyRepositoryInterface;
use Doctrine\DBAL\Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use UnexpectedValueException;

#[AsCommand(
    name: self::INDEX_PROPERTY_EMBEDDINGS,
    description: 'Индексирует объекты недвижимости для семантического поиска',
)]
final class ReindexPropertyEmbeddingsCommand extends Command
{
    private const string INDEX_PROPERTY_EMBEDDINGS = 'property:index';

    private const int BATCH_SIZE = 100;

    private const int PROPERTY_BATCH_SIZE = 200;

    public function __construct(
        private readonly PropertyRepositoryInterface $propertyRepository,
        private readonly EmbeddingClientInterface $embeddingClient,
        private readonly PropertyEmbeddingRepositoryInterface $propertyEmbeddingRepository,
    )
    {
        parent::__construct();
    }

    /**
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $batch = [];
        $afterId = $indexed = $skipped = 0;

        while (true) {
            $properties = $this->propertyRepository->fetchBatch($afterId, self::PROPERTY_BATCH_SIZE);

            if ($properties === []) {
                break;
            }

            foreach ($properties as $property) {
                $actualHash = $this->hash($property['advantages']);

                if ($actualHash === $property['content_hash']) {
                    ++$skipped;
                    continue;
                }

                $batch[] = [
                    'propertyId' => $property['id'],
                    'textHash' => $actualHash,
                    'request' => new EmbeddingRequest(
                        text: $property['advantages'],
                        purpose: EmbeddingPurpose::DOCUMENT,
                    ),
                ];

                if (count($batch) >= self::BATCH_SIZE) {
                    $indexed += $this->processBatch($batch);
                    $batch = [];
                }
            }

            $afterId = $properties[array_key_last($properties)]['id'];
        }

        if ($batch !== []) {
            $indexed += $this->processBatch($batch);
        }

        $output->writeln(sprintf(
            'Индексация завершена. Проиндексировано: %d, пропущено: %d.',
            $indexed,
            $skipped,
        ));

        return Command::SUCCESS;
    }

    /**
     * @param list<array{
     *     propertyId: int,
     *     textHash: string,
     *     request: EmbeddingRequest
     * }> $batch
     * @throws Exception
     */
    private function processBatch(array $batch): int
    {
        $requests = array_column($batch, 'request');
        $responses = $this->embeddingClient->embedBatch($requests);

        if (count($responses) !== count($batch)) {
            throw new UnexpectedValueException(sprintf(
                'Количество ответов (%d) не совпадает с количеством запросов (%d).',
                count($responses),
                count($batch),
            ));
        }

        $items = [];

        foreach ($batch as $index => $item) {
            $items[] = [
                'propertyId' => $item['propertyId'],
                'embedding' => $responses[$index]->embedding,
                'contentHash' => $item['textHash'],
            ];
        }

        $this->propertyEmbeddingRepository->saveBatch($items);

        return count($items);
    }

    public function hash(string $advantages): string
    {
        return hash('sha256', $this->normalize($advantages));
    }

    public function normalize(string $advantages): string
    {
        $normalized = preg_replace('/\s+/u', ' ', $advantages);
        return trim($normalized ?? $advantages);
    }
}

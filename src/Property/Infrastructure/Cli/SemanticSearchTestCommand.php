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

/**
 * bin/console property:semantic-search-test "на территории бассейн"
 */
#[AsCommand(
    name: self::PROPERTY_SEMANTIC_SEARCH_TEST,
    description: 'Проверяет семантический поиск недвижимости без агента',
)]
final class SemanticSearchTestCommand extends Command
{
    private const string PROPERTY_SEMANTIC_SEARCH_TEST = 'property:semantic-search-test';

    public function __construct(
        private readonly PropertyRepositoryInterface $propertyRepository,
        private readonly EmbeddingClientInterface $embeddingClient,
        private readonly PropertyEmbeddingRepositoryInterface $propertyEmbeddingRepository
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            name: 'query',
            description: 'Текст поискового запроса',
            default: 'с видом на море'
        );
    }

    /**
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $query = (string)$input->getArgument('query');

        $embedding = $this->embeddingClient->embed(
            new EmbeddingRequest(
                text: $query,
                purpose: EmbeddingPurpose::QUERY
            )
        )->embedding;

        $ids = $this->propertyEmbeddingRepository
            ->findSimilar($embedding ?? []);

        $output->writeln(sprintf('Найдено объектов: %d', count($ids)));

        foreach ($ids as $id) {
            $property = $this->propertyRepository->find($id);

            if ($property === null) {
                continue;
            }

            $output->writeln(sprintf(
                'ID %d: %s',
                $property->getId(),
                $property->getDescription() ?? 'нет описания',
            ));
        }

        $output->writeln('COUNT(' . count($ids) . ')');

        return Command::SUCCESS;
    }
}

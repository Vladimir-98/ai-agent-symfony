<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\SearchKnowledge;

use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Contract\ToolInterface;
use App\Agent\Application\Tool\SearchKnowledge\In\SearchKnowledgeInput;
use App\Agent\Application\Tool\ToolDtoFactory;
use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeItem;
use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out\SearchKnowledgeView;
use App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\SearchKnowledgeBaseQuery;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;

/**
 * Тул: поиск по справочной базе агентства.
 */
final readonly class SearchKnowledgeBaseTool implements ToolInterface
{
    public function __construct(
        private QueryBusInterface $queryBus,
        private ToolDtoFactory $toolDtoFactory,
    )
    {
    }

    public function getName(): string
    {
        return 'search_knowledge_base';
    }

    public function getDescription(): string
    {
        return 'Поиск по справочной базе агентства: ипотека, документы, порядок сделки. '
            . 'Только для вопросов о процессах агентства. Не использовать для поиска объектов '
            . 'и для вопросов о самом диалоге.';
    }

    public function getPrompt(): string
    {
        return <<<'TEXT'
            База знаний:
            - О процессах агентства отвечай только по найденным фрагментам.
            - Фрагментов нет или в них нет ответа: скажи, что не знаешь. Общие знания не используй.
            TEXT;
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => ['type' => 'string', 'description' => 'Вопрос или тема на русском языке'],
            ],
            'required' => ['query'],
        ];
    }

    public function execute(array $arguments, LoopRequest $request): array
    {

        /** @var SearchKnowledgeInput $dto */
        $dto = $this->toolDtoFactory->make(SearchKnowledgeInput::class, $arguments);

        /** @var SearchKnowledgeView $searchView */
        $searchView = $this->queryBus->ask(new SearchKnowledgeBaseQuery($dto->query));

        if ($searchView->count === 0) {
            return [
                'found' => 0,
                'hint' => 'В базе знаний ничего не найдено'
            ];
        }

        return [
            'found' => $searchView->count,
            'fragments' => array_map(
                static fn(SearchKnowledgeItem $h): array => [
                    'article' => $h->article,
                    'section' => $h->section,
                    'text' => $h->text,
                ],
                $searchView->hits,
            ),
        ];
    }
}

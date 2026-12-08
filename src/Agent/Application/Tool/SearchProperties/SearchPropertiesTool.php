<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\SearchProperties;

use App\Agent\Application\Port\Out\Property\PropertyProviderInterface;
use App\Agent\Application\Port\Out\Property\SearchPropertyCriteria;
use App\Agent\Application\Port\Out\Property\SearchPropertyItem;
use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Contract\ToolInterface;
use App\Agent\Application\Tool\SearchProperties\In\SearchPropertyInput;
use App\Agent\Application\Tool\ToolDtoFactory;
use App\Property\Domain\Enum\PropertyType;

/**
 * Тул поиска объектов по структурированным критериям.
 */
final readonly class SearchPropertiesTool implements ToolInterface
{
    public function __construct(
        private ToolDtoFactory $toolDtoFactory,
        private PropertyProviderInterface $propertyProvider,
    )
    {
    }

    public function getName(): string
    {
        return 'search_properties';
    }

    public function getDescription(): string
    {
        return 'Ищет доступные объекты недвижимости. Все параметры необязательны, '
            . 'передавай только названные менеджером. Аргументы на русском. '
            . 'Возвращает не более 5 объектов, отсортированных по цене.';
    }

    public function getPrompt(): string
    {
        return <<<'TEXT'
            Поиск объектов:
            - Нет города в словах менеджера или в этом диалоге: спроси его до поиска, не придумывай. Город назван менеджером: ищи сразу, про остальные параметры не спрашивай. Уточнение предлагай после результатов.
            - Ничего не найдено: не повторяй поиск молча. Ослабь одно второстепенное условие (сначала район, площадь, этаж; цена и комнаты в последнюю очередь) и назови, какое. Явные условия молча не меняй. Если и после этого пусто, скажи честно и предложи дальнейшие шаги.
            - Поля клиента из <client_facts> это справка, не подставляй их в критерии поиска, а предложи менеджеру использовать их: назови значение и спроси, подходит ли оно.
            - Не называй объект подходящим по бюджету, если цена выше максимума.
            - Если данные не подтверждают мягкое пожелание, начни с фразы «точных совпадений не найдено», затем перечисли ближайшие варианты с пометкой «пожелание не подтверждено».
            - Упоминая объект, пиши его id как [id 123]: результаты поиска в истории не хранятся, id нужен для повторного запроса.
            TEXT;
    }

    /**
     * @return array<string, mixed>
     */
    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'roomsMin' => ['type' => 'integer', 'description' => 'Минимальное число комнат'],
                'roomsMax' => ['type' => 'integer', 'description' => 'Максимальное число комнат'],
                'priceMax' => ['type' => 'integer', 'description' => 'Максимальная цена в рублях'],
                'city' => ['type' => 'string', 'description' => 'Название города'],
                'district' => ['type' => 'string', 'description' => 'Название района или его часть'],
                'floorMin' => ['type' => 'integer', 'description' => 'Минимальный этаж'],
                'areaMin' => ['type' => 'number', 'description' => 'Минимальная площадь в м²'],
                'type' => [
                    'type' => 'string',
                    'enum' => PropertyType::values(),
                    'description' => 'Тип объекта',
                ],
                'semanticQuery' => [
                    'type' => 'string',
                    'description' => 'Смысловые пожелания для векторного поиска, не представленные отдельными параметрами. Например: рядом с парком, тихий район, для семьи с ребёнком.',
                ],
            ],
            'required' => ['city'],
        ];
    }

    /**
     * @param array<string, mixed> $arguments
     *
     * @return array{
     *     count: int,
     *     items: list<array<string, mixed>>,
     *     hint?: string
     * }
     */
    public function execute(array $arguments, LoopRequest $request): array
    {
        /** @var SearchPropertyInput $dto */
        $dto = $this->toolDtoFactory->make(SearchPropertyInput::class, $arguments);

        $searchView = $this->propertyProvider->search(
            new SearchPropertyCriteria(
                roomsMin: $dto->roomsMin,
                roomsMax: $dto->roomsMax,
                priceMax: $dto->priceMax,
                city: $dto->city,
                district: $dto->district,
                floorMin: $dto->floorMin,
                areaMin: $dto->areaMin,
                type: $dto->type?->value,
                semanticQuery: $dto->semanticQuery
            )
        );

        return [
            'count' => $searchView->count,
            'items' => array_map(
                static fn(SearchPropertyItem $item): array => $item->toArray(),
                $searchView->searchProperties,
            ),
        ];
    }
}

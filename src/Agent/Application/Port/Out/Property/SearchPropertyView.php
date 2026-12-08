<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Property;

final readonly class SearchPropertyView
{
    /**
     * @param list<SearchPropertyItem> $searchProperties
     */
    public function __construct(
        public array $searchProperties,
        public int $count
    )
    {
    }

    /**
     * @return array{count: int, items: list<array<string, mixed>>}
     */
    public function toArray(): array
    {
        return [
            'count' => $this->count,
            'items' => array_map(
                fn(SearchPropertyItem $item): array => $item->toArray(),
                $this->searchProperties,
            ),
        ];
    }
}

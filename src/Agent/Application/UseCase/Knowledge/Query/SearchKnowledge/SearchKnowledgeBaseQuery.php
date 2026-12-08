<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge;

final readonly class SearchKnowledgeBaseQuery
{
    public function __construct(
        public string $text,
        public int $limit = 5,
    )
    {
    }
}

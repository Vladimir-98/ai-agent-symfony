<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out;

final readonly class SearchKnowledgeItem
{
    public function __construct(
        public string $article,
        public string $section,
        public string $text,
        public float $distance,
    )
    {
    }
}

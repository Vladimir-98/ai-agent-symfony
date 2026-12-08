<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Query\SearchKnowledge\Out;

use App\Agent\Application\Tool\SearchKnowledge\In\SearchKnowledgeInput;

final readonly class SearchKnowledgeView
{
    /**
     * @param list<SearchKnowledgeInput> $hits
     */
    public function __construct(
        public array $hits,
        public int $count,
    )
    {
    }
}

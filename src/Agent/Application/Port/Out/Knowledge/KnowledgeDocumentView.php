<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Knowledge;

final readonly class KnowledgeDocumentView
{
    public function __construct(
        public string $source,
        public string $content,
    )
    {
    }
}

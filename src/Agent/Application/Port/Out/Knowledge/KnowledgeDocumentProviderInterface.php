<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Knowledge;

use App\Agent\Application\Exception\Knowledge\KnowledgeDirectoryNotFoundException;

interface KnowledgeDocumentProviderInterface
{
    /**
     * Возвращает все документы базы знаний.
     *
     * @return iterable<KnowledgeDocumentView>
     * @throws KnowledgeDirectoryNotFoundException
     */
    public function provide(): iterable;
}

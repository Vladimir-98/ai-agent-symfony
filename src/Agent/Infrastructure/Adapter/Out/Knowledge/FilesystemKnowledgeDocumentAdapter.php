<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\Knowledge;

use App\Agent\Application\Exception\Knowledge\KnowledgeDirectoryNotFoundException;
use App\Agent\Application\Port\Out\Knowledge\KnowledgeDocumentProviderInterface;
use App\Agent\Application\Port\Out\Knowledge\KnowledgeDocumentView;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Finder\Finder;

final readonly class FilesystemKnowledgeDocumentAdapter implements KnowledgeDocumentProviderInterface
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/knowledge')]
        private string $knowledgeDir,
    )
    {
    }

    public function provide(): iterable
    {
        if (!is_dir($this->knowledgeDir)) {
            throw new KnowledgeDirectoryNotFoundException(
                sprintf('Knowledge base directory "%s" not found.', $this->knowledgeDir)
            );
        }

        $files = new Finder()->files()->in($this->knowledgeDir)->name('*.md');

        foreach ($files as $file) {
            yield new KnowledgeDocumentView(
                source: $file->getFilename(),
                content: $file->getContents(),
            );
        }
    }
}

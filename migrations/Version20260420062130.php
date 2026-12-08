<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260420062130 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE knowledge_chunk_embedding (
              chunk_id INT PRIMARY KEY REFERENCES knowledge_chunk(id) ON DELETE CASCADE,
              embedding vector(768) NOT NULL
            )
        SQL);
        $this->addSql('CREATE INDEX ON knowledge_chunk_embedding USING hnsw (embedding vector_cosine_ops)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE knowledge_chunk_embedding');
    }
}

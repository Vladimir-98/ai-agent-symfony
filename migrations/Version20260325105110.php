<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325105110 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE property_embedding (
                id BIGSERIAL NOT NULL,
                property_id INT NOT NULL,
                embedding VECTOR(768) NOT NULL,
                content_hash VARCHAR(64) NOT NULL,
                updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
                PRIMARY KEY(id),
                CONSTRAINT uniq_property_embedding_property UNIQUE (property_id),
                CONSTRAINT fk_property_embedding_property
                    FOREIGN KEY (property_id)
                    REFERENCES property (id)
                    ON DELETE CASCADE
            )
        SQL);
        $this->addSql('CREATE INDEX ON property_embedding USING hnsw (embedding vector_cosine_ops)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE property_embedding');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260413095150 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE role ADD tools JSON NOT NULL');
        $this->addSql('ALTER TABLE role ADD daily_budget_usd DOUBLE PRECISION DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE "role" DROP tools');
        $this->addSql('ALTER TABLE "role" DROP daily_budget_usd');
    }
}

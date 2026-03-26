<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260323074821 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add missing reorder_level column to stock table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE stock ADD reorder_level INT NOT NULL DEFAULT 0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE stock DROP COLUMN reorder_level');
    }
}

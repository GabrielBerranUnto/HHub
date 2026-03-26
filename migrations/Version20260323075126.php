<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260323075126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Sync product and user tables with current entities';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD description LONGTEXT DEFAULT NULL, DROP category, DROP stock_quantity, DROP supplier_name, CHANGE price price NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE user DROP COLUMN full_name');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP description, ADD category VARCHAR(255) NOT NULL, ADD stock_quantity VARCHAR(255) NOT NULL, ADD supplier_name VARCHAR(255) NOT NULL, CHANGE price price VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE user ADD full_name VARCHAR(255) NOT NULL');
    }
}

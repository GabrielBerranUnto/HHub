<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251026140000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add date_added column to stocks table with default current timestamp';
    }

    public function up(Schema $schema): void
    {
        // Add the column safely with a default CURRENT_TIMESTAMP
        $this->addSql('ALTER TABLE stocks ADD date_added DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE stocks DROP date_added');
    }
}

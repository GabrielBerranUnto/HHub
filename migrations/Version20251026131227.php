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
        // This migration is obsolete - the stocks table was dropped in a later migration
        // No changes needed
    }

    public function down(Schema $schema): void
    {
        // This migration is obsolete - the stocks table was dropped in a later migration
        // No changes needed
    }
}

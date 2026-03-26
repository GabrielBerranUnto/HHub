<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251026131637 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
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

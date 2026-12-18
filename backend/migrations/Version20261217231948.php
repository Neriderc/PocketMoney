<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217231948 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE wishlist_item ADD COLUMN url VARCHAR(2048) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE TEMPORARY TABLE __temp__wishlist_item AS SELECT id, wishlist_id, description, amount, created_at, updated_at, priority FROM wishlist_item');
        $this->addSql('DROP TABLE wishlist_item');
        $this->addSql('CREATE TABLE wishlist_item (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, wishlist_id INTEGER NOT NULL, description VARCHAR(255) NOT NULL, amount DOUBLE PRECISION DEFAULT NULL, created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , updated_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , priority INTEGER DEFAULT NULL, CONSTRAINT FK_6424F4E8FB8E54CD FOREIGN KEY (wishlist_id) REFERENCES wishlist (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO wishlist_item (id, wishlist_id, description, amount, created_at, updated_at, priority) SELECT id, wishlist_id, description, amount, created_at, updated_at, priority FROM __temp__wishlist_item');
        $this->addSql('DROP TABLE __temp__wishlist_item');
        $this->addSql('CREATE INDEX IDX_6424F4E8FB8E54CD ON wishlist_item (wishlist_id)');
    }
}

<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210144650 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__game AS SELECT id, name, description, price, player_min, player_max, starred FROM game');
        $this->addSql('DROP TABLE game');
        $this->addSql('CREATE TABLE game (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, description VARCHAR(255) NOT NULL, price NUMERIC(6, 2) NOT NULL, player_min INTEGER NOT NULL, player_max INTEGER DEFAULT NULL, starred BOOLEAN NOT NULL)');
        $this->addSql('INSERT INTO game (id, name, description, price, player_min, player_max, starred) SELECT id, name, description, price, player_min, player_max, starred FROM __temp__game');
        $this->addSql('DROP TABLE __temp__game');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__game AS SELECT id, name, description, price, player_min, player_max, starred FROM game');
        $this->addSql('DROP TABLE game');
        $this->addSql('CREATE TABLE game (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(100) NOT NULL, description VARCHAR(255) NOT NULL, price NUMERIC(6, 2) NOT NULL, player_min INTEGER NOT NULL, player_max INTEGER NOT NULL, starred BOOLEAN NOT NULL)');
        $this->addSql('INSERT INTO game (id, name, description, price, player_min, player_max, starred) SELECT id, name, description, price, player_min, player_max, starred FROM __temp__game');
        $this->addSql('DROP TABLE __temp__game');
    }
}

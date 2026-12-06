<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261206222121 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE backlog (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(20) NOT NULL, objectif VARCHAR(120) DEFAULT NULL, added_at DATETIME NOT NULL, game_id INT NOT NULL, owner_id INT NOT NULL, INDEX IDX_269205E48FD905 (game_id), INDEX IDX_2692057E3C61F9 (owner_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE backlog ADD CONSTRAINT FK_269205E48FD905 FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE backlog ADD CONSTRAINT FK_2692057E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE backlog DROP FOREIGN KEY FK_269205E48FD905');
        $this->addSql('ALTER TABLE backlog DROP FOREIGN KEY FK_2692057E3C61F9');
        $this->addSql('DROP TABLE backlog');
    }
}

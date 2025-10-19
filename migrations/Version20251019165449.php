<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251019165449 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table periode_academique';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE periode_academique (id INT AUTO_INCREMENT NOT NULL, cycle_id INT NOT NULL, periode_id INT NOT NULL, INDEX IDX_776308FF5EC1162 (cycle_id), INDEX IDX_776308FFF384C1CF (periode_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE periode_academique ADD CONSTRAINT FK_776308FF5EC1162 FOREIGN KEY (cycle_id) REFERENCES cycle (id)');
        $this->addSql('ALTER TABLE periode_academique ADD CONSTRAINT FK_776308FFF384C1CF FOREIGN KEY (periode_id) REFERENCES periode (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE periode_academique DROP FOREIGN KEY FK_776308FF5EC1162');
        $this->addSql('ALTER TABLE periode_academique DROP FOREIGN KEY FK_776308FFF384C1CF');
        $this->addSql('DROP TABLE periode_academique');
    }
}

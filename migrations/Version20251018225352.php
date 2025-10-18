<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251018225352 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table civilite';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE civilite (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, abreviation VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_2C4C1BD6A4D60759 (libelle), UNIQUE INDEX UNIQ_2C4C1BD686B470F8 (abreviation), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE civilite');
    }
}

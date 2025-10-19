<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251019111959 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE filiere_annee_courante (id INT AUTO_INCREMENT NOT NULL, filiere_id INT NOT NULL, anneecourante_id INT NOT NULL, INDEX IDX_F1786521180AA129 (filiere_id), INDEX IDX_F1786521BBA69FD (anneecourante_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE filiere_annee_courante ADD CONSTRAINT FK_F1786521180AA129 FOREIGN KEY (filiere_id) REFERENCES filiere (id)');
        $this->addSql('ALTER TABLE filiere_annee_courante ADD CONSTRAINT FK_F1786521BBA69FD FOREIGN KEY (anneecourante_id) REFERENCES annee_courante (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE filiere_annee_courante DROP FOREIGN KEY FK_F1786521180AA129');
        $this->addSql('ALTER TABLE filiere_annee_courante DROP FOREIGN KEY FK_F1786521BBA69FD');
        $this->addSql('DROP TABLE filiere_annee_courante');
    }
}

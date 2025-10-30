<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251030164500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table Evaluation';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE evaluation (id INT AUTO_INCREMENT NOT NULL, periodeacademique_id INT NOT NULL, disciplinefiliere_id INT NOT NULL, classe_id INT NOT NULL, typeevaluation_id INT NOT NULL, anneeacademqiue_id INT NOT NULL, date DATETIME NOT NULL, duree INT NOT NULL, bareme INT NOT NULL, INDEX IDX_1323A575DE1652FC (periodeacademique_id), INDEX IDX_1323A575E2A19FC (disciplinefiliere_id), INDEX IDX_1323A5758F5EA509 (classe_id), INDEX IDX_1323A57598748EEA (typeevaluation_id), INDEX IDX_1323A575648CAF95 (anneeacademqiue_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575DE1652FC FOREIGN KEY (periodeacademique_id) REFERENCES periode_academique (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575E2A19FC FOREIGN KEY (disciplinefiliere_id) REFERENCES discipline_filiere (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A5758F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A57598748EEA FOREIGN KEY (typeevaluation_id) REFERENCES type_evaluation (id)');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575648CAF95 FOREIGN KEY (anneeacademqiue_id) REFERENCES annee_academique (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575DE1652FC');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575E2A19FC');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A5758F5EA509');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A57598748EEA');
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575648CAF95');
        $this->addSql('DROP TABLE evaluation');
    }
}

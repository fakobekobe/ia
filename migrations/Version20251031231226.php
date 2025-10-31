<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251031231226 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Modification du champs anneeacademique';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575648CAF95');
        $this->addSql('DROP INDEX IDX_1323A575648CAF95 ON evaluation');
        $this->addSql('ALTER TABLE evaluation CHANGE anneeacademqiue_id anneeacademique_id INT NOT NULL');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575DF38FDCA FOREIGN KEY (anneeacademique_id) REFERENCES annee_academique (id)');
        $this->addSql('CREATE INDEX IDX_1323A575DF38FDCA ON evaluation (anneeacademique_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evaluation DROP FOREIGN KEY FK_1323A575DF38FDCA');
        $this->addSql('DROP INDEX IDX_1323A575DF38FDCA ON evaluation');
        $this->addSql('ALTER TABLE evaluation CHANGE anneeacademique_id anneeacademqiue_id INT NOT NULL');
        $this->addSql('ALTER TABLE evaluation ADD CONSTRAINT FK_1323A575648CAF95 FOREIGN KEY (anneeacademqiue_id) REFERENCES annee_academique (id)');
        $this->addSql('CREATE INDEX IDX_1323A575648CAF95 ON evaluation (anneeacademqiue_id)');
    }
}

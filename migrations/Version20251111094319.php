<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251111094319 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout du champ discipline_filiere à la table cours_classe';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cours_classe ADD discipline_filiere_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE cours_classe ADD CONSTRAINT FK_E007AEFE8DEE57B2 FOREIGN KEY (discipline_filiere_id) REFERENCES discipline_filiere (id)');
        $this->addSql('CREATE INDEX IDX_E007AEFE8DEE57B2 ON cours_classe (discipline_filiere_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cours_classe DROP FOREIGN KEY FK_E007AEFE8DEE57B2');
        $this->addSql('DROP INDEX IDX_E007AEFE8DEE57B2 ON cours_classe');
        $this->addSql('ALTER TABLE cours_classe DROP discipline_filiere_id');
    }
}

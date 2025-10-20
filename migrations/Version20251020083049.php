<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251020083049 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table discipline_filiere';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE discipline_filiere (id INT AUTO_INCREMENT NOT NULL, filiere_id INT NOT NULL, discipline_id INT NOT NULL, INDEX IDX_44183DC2180AA129 (filiere_id), INDEX IDX_44183DC2A5522701 (discipline_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE discipline_filiere ADD CONSTRAINT FK_44183DC2180AA129 FOREIGN KEY (filiere_id) REFERENCES filiere_annee_courante (id)');
        $this->addSql('ALTER TABLE discipline_filiere ADD CONSTRAINT FK_44183DC2A5522701 FOREIGN KEY (discipline_id) REFERENCES discipline (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE discipline_filiere DROP FOREIGN KEY FK_44183DC2180AA129');
        $this->addSql('ALTER TABLE discipline_filiere DROP FOREIGN KEY FK_44183DC2A5522701');
        $this->addSql('DROP TABLE discipline_filiere');
    }
}

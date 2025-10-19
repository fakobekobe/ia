<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251019071811 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Mise a jour de la table filiere pour ajouter le champ options';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE filiere ADD options_id INT NOT NULL');
        $this->addSql('ALTER TABLE filiere ADD CONSTRAINT FK_2ED05D9E3ADB05F1 FOREIGN KEY (options_id) REFERENCES `options` (id)');
        $this->addSql('CREATE INDEX IDX_2ED05D9E3ADB05F1 ON filiere (options_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE filiere DROP FOREIGN KEY FK_2ED05D9E3ADB05F1');
        $this->addSql('DROP INDEX IDX_2ED05D9E3ADB05F1 ON filiere');
        $this->addSql('ALTER TABLE filiere DROP options_id');
    }
}

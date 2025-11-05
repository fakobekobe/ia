<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251105093022 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Modification des tables questionnaire, proposition et correction';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction CHANGE contenu contenu VARCHAR(500) DEFAULT NULL');
        $this->addSql('ALTER TABLE proposition CHANGE contenu contenu VARCHAR(500) NOT NULL');
        $this->addSql('ALTER TABLE questionnaire ADD question VARCHAR(500) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction CHANGE contenu contenu VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE proposition CHANGE contenu contenu VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE questionnaire DROP question');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130083726 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout des champs type_questionnaire_texte et type_questionnaire_fichier';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE configuration ADD type_questionnaire_texte INT DEFAULT NULL, ADD type_questionnaire_fichier INT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE configuration DROP type_questionnaire_texte, DROP type_questionnaire_fichier');
    }
}

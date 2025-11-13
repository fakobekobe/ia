<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251113204544 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table reponse';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE reponse (id INT AUTO_INCREMENT NOT NULL, questionnaire_evaluation_id INT NOT NULL, inscription_id INT NOT NULL, proposition_id INT DEFAULT NULL, contenu VARCHAR(500) DEFAULT NULL, note INT DEFAULT 0 NOT NULL, INDEX IDX_5FB6DEC7B6EEC00A (questionnaire_evaluation_id), INDEX IDX_5FB6DEC75DAC5993 (inscription_id), INDEX IDX_5FB6DEC7DB96F9E (proposition_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC7B6EEC00A FOREIGN KEY (questionnaire_evaluation_id) REFERENCES question_evaluation (id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC75DAC5993 FOREIGN KEY (inscription_id) REFERENCES inscription (id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC7DB96F9E FOREIGN KEY (proposition_id) REFERENCES proposition (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC7B6EEC00A');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC75DAC5993');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC7DB96F9E');
        $this->addSql('DROP TABLE reponse');
    }
}

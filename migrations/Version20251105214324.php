<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251105214324 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table questionevaluation';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE question_evaluation (id INT AUTO_INCREMENT NOT NULL, evaluation_id INT NOT NULL, questionnaire_id INT NOT NULL, ordre_id INT NOT NULL, INDEX IDX_74F73AFD456C5646 (evaluation_id), INDEX IDX_74F73AFDCE07E8FF (questionnaire_id), INDEX IDX_74F73AFD9291498C (ordre_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE question_evaluation ADD CONSTRAINT FK_74F73AFD456C5646 FOREIGN KEY (evaluation_id) REFERENCES evaluation (id)');
        $this->addSql('ALTER TABLE question_evaluation ADD CONSTRAINT FK_74F73AFDCE07E8FF FOREIGN KEY (questionnaire_id) REFERENCES questionnaire (id)');
        $this->addSql('ALTER TABLE question_evaluation ADD CONSTRAINT FK_74F73AFD9291498C FOREIGN KEY (ordre_id) REFERENCES ordre (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE question_evaluation DROP FOREIGN KEY FK_74F73AFD456C5646');
        $this->addSql('ALTER TABLE question_evaluation DROP FOREIGN KEY FK_74F73AFDCE07E8FF');
        $this->addSql('ALTER TABLE question_evaluation DROP FOREIGN KEY FK_74F73AFD9291498C');
        $this->addSql('DROP TABLE question_evaluation');
    }
}

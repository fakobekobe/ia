<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251103092348 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des table proposition, questionnaire et correction';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE correction (id INT AUTO_INCREMENT NOT NULL, proposition_id INT NOT NULL, contenu VARCHAR(255) DEFAULT NULL, INDEX IDX_A29DA1B8DB96F9E (proposition_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE proposition (id INT AUTO_INCREMENT NOT NULL, questionnaire_id INT NOT NULL, contenu VARCHAR(255) NOT NULL, INDEX IDX_C7CDC353CE07E8FF (questionnaire_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE questionnaire (id INT AUTO_INCREMENT NOT NULL, professeur_id INT NOT NULL, filiere_id INT NOT NULL, typequestionnaire_id INT NOT NULL, date DATETIME NOT NULL, INDEX IDX_7A64DAFBAB22EE9 (professeur_id), INDEX IDX_7A64DAF180AA129 (filiere_id), INDEX IDX_7A64DAF44E89B67 (typequestionnaire_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE correction ADD CONSTRAINT FK_A29DA1B8DB96F9E FOREIGN KEY (proposition_id) REFERENCES proposition (id)');
        $this->addSql('ALTER TABLE proposition ADD CONSTRAINT FK_C7CDC353CE07E8FF FOREIGN KEY (questionnaire_id) REFERENCES questionnaire (id)');
        $this->addSql('ALTER TABLE questionnaire ADD CONSTRAINT FK_7A64DAFBAB22EE9 FOREIGN KEY (professeur_id) REFERENCES professeur (id)');
        $this->addSql('ALTER TABLE questionnaire ADD CONSTRAINT FK_7A64DAF180AA129 FOREIGN KEY (filiere_id) REFERENCES filiere (id)');
        $this->addSql('ALTER TABLE questionnaire ADD CONSTRAINT FK_7A64DAF44E89B67 FOREIGN KEY (typequestionnaire_id) REFERENCES type_questionnaire (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction DROP FOREIGN KEY FK_A29DA1B8DB96F9E');
        $this->addSql('ALTER TABLE proposition DROP FOREIGN KEY FK_C7CDC353CE07E8FF');
        $this->addSql('ALTER TABLE questionnaire DROP FOREIGN KEY FK_7A64DAFBAB22EE9');
        $this->addSql('ALTER TABLE questionnaire DROP FOREIGN KEY FK_7A64DAF180AA129');
        $this->addSql('ALTER TABLE questionnaire DROP FOREIGN KEY FK_7A64DAF44E89B67');
        $this->addSql('DROP TABLE correction');
        $this->addSql('DROP TABLE proposition');
        $this->addSql('DROP TABLE questionnaire');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251105133107 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Modification des table proposition et correction pour la prise en compte du mode cascade';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction DROP FOREIGN KEY FK_A29DA1B8DB96F9E');
        $this->addSql('ALTER TABLE correction ADD CONSTRAINT FK_A29DA1B8DB96F9E FOREIGN KEY (proposition_id) REFERENCES proposition (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE proposition DROP FOREIGN KEY FK_C7CDC353CE07E8FF');
        $this->addSql('ALTER TABLE proposition ADD CONSTRAINT FK_C7CDC353CE07E8FF FOREIGN KEY (questionnaire_id) REFERENCES questionnaire (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction DROP FOREIGN KEY FK_A29DA1B8DB96F9E');
        $this->addSql('ALTER TABLE correction ADD CONSTRAINT FK_A29DA1B8DB96F9E FOREIGN KEY (proposition_id) REFERENCES proposition (id)');
        $this->addSql('ALTER TABLE proposition DROP FOREIGN KEY FK_C7CDC353CE07E8FF');
        $this->addSql('ALTER TABLE proposition ADD CONSTRAINT FK_C7CDC353CE07E8FF FOREIGN KEY (questionnaire_id) REFERENCES questionnaire (id)');
    }
}

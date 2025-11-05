<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251105104227 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Modification de la table correction';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction DROP INDEX IDX_A29DA1B8DB96F9E, ADD UNIQUE INDEX UNIQ_A29DA1B8DB96F9E (proposition_id)');
        $this->addSql('ALTER TABLE correction DROP contenu');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE correction DROP INDEX UNIQ_A29DA1B8DB96F9E, ADD INDEX IDX_A29DA1B8DB96F9E (proposition_id)');
        $this->addSql('ALTER TABLE correction ADD contenu VARCHAR(500) DEFAULT NULL');
    }
}

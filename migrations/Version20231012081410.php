<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231012081410 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE companies_profile ADD categorie_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE companies_profile ADD CONSTRAINT FK_5D26236F8A3C7387 FOREIGN KEY (categorie_id_id) REFERENCES companie_categories (id)');
        $this->addSql('CREATE INDEX IDX_5D26236F8A3C7387 ON companies_profile (categorie_id_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE companies_profile DROP FOREIGN KEY FK_5D26236F8A3C7387');
        $this->addSql('DROP INDEX IDX_5D26236F8A3C7387 ON companies_profile');
        $this->addSql('ALTER TABLE companies_profile DROP categorie_id_id');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231016083301 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE message ADD obj LONGTEXT DEFAULT NULL, ADD send_type TINYINT(1) NOT NULL, ADD user_delete TINYINT(1) NOT NULL, ADD companie_delete TINYINT(1) NOT NULL, CHANGE send_date send_date DATETIME NOT NULL');
        $this->addSql('ALTER TABLE user_profile ADD location LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE message DROP obj, DROP send_type, DROP user_delete, DROP companie_delete, CHANGE send_date send_date DATE NOT NULL');
        $this->addSql('ALTER TABLE user_profile DROP location');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231012135350 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_job_categories (advertisements_id INT NOT NULL, job_categories_id INT NOT NULL, INDEX IDX_CAD9ABB16DB58F3E (advertisements_id), INDEX IDX_CAD9ABB19CC4A7B (job_categories_id), PRIMARY KEY(advertisements_id, job_categories_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE advertisements_job_categories ADD CONSTRAINT FK_CAD9ABB16DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_job_categories ADD CONSTRAINT FK_CAD9ABB19CC4A7B FOREIGN KEY (job_categories_id) REFERENCES job_categories (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_jobcategories DROP FOREIGN KEY FK_52117AE56DB58F3E');
        $this->addSql('ALTER TABLE advertisements_jobcategories DROP FOREIGN KEY FK_52117AE5F72AE331');
        $this->addSql('DROP TABLE advertisements_jobcategories');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_jobcategories (advertisements_id INT NOT NULL, jobcategories_id INT NOT NULL, INDEX IDX_52117AE5F72AE331 (jobcategories_id), INDEX IDX_52117AE56DB58F3E (advertisements_id), PRIMARY KEY(advertisements_id, jobcategories_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE advertisements_jobcategories ADD CONSTRAINT FK_52117AE56DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_jobcategories ADD CONSTRAINT FK_52117AE5F72AE331 FOREIGN KEY (jobcategories_id) REFERENCES job_categories (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_job_categories DROP FOREIGN KEY FK_CAD9ABB16DB58F3E');
        $this->addSql('ALTER TABLE advertisements_job_categories DROP FOREIGN KEY FK_CAD9ABB19CC4A7B');
        $this->addSql('DROP TABLE advertisements_job_categories');
    }
}

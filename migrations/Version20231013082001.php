<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231013082001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_job_categories (advertisements_id INT NOT NULL, job_categories_id INT NOT NULL, INDEX IDX_CAD9ABB16DB58F3E (advertisements_id), INDEX IDX_CAD9ABB19CC4A7B (job_categories_id), PRIMARY KEY(advertisements_id, job_categories_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE companie_categories (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE job_categories (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE advertisements_job_categories ADD CONSTRAINT FK_CAD9ABB16DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_job_categories ADD CONSTRAINT FK_CAD9ABB19CC4A7B FOREIGN KEY (job_categories_id) REFERENCES job_categories (id) ON DELETE CASCADE');
        $this->addSql('DROP TABLE companies');
        $this->addSql('ALTER TABLE advertisements ADD companie_id_id INT DEFAULT NULL, ADD type_contrat VARCHAR(255) DEFAULT NULL, ADD type_job VARCHAR(255) DEFAULT NULL, ADD salary VARCHAR(255) DEFAULT NULL, ADD work_time VARCHAR(255) DEFAULT NULL, DROP categories, DROP id_companies, DROP contrat_type, DROP travail_type, DROP salaire, DROP worktime, DROP job_type, CHANGE description description LONGTEXT NOT NULL, CHANGE end_date end_date DATE DEFAULT NULL, CHANGE public_date public_date DATE NOT NULL');
        $this->addSql('ALTER TABLE advertisements ADD CONSTRAINT FK_5C755F1EB84BDD89 FOREIGN KEY (companie_id_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_5C755F1EB84BDD89 ON advertisements (companie_id_id)');
        $this->addSql('ALTER TABLE companies_profile ADD categorie_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE companies_profile ADD CONSTRAINT FK_5D26236F8A3C7387 FOREIGN KEY (categorie_id_id) REFERENCES companie_categories (id)');
        $this->addSql('CREATE INDEX IDX_5D26236F8A3C7387 ON companies_profile (categorie_id_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE companies_profile DROP FOREIGN KEY FK_5D26236F8A3C7387');
        $this->addSql('CREATE TABLE companies (id INT AUTO_INCREMENT NOT NULL, id_companies INT NOT NULL, info VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, location VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE advertisements_job_categories DROP FOREIGN KEY FK_CAD9ABB16DB58F3E');
        $this->addSql('ALTER TABLE advertisements_job_categories DROP FOREIGN KEY FK_CAD9ABB19CC4A7B');
        $this->addSql('DROP TABLE advertisements_job_categories');
        $this->addSql('DROP TABLE companie_categories');
        $this->addSql('DROP TABLE job_categories');
        $this->addSql('ALTER TABLE advertisements DROP FOREIGN KEY FK_5C755F1EB84BDD89');
        $this->addSql('DROP INDEX IDX_5C755F1EB84BDD89 ON advertisements');
        $this->addSql('ALTER TABLE advertisements ADD categories VARCHAR(255) NOT NULL, ADD id_companies VARCHAR(255) NOT NULL, ADD contrat_type VARCHAR(255) NOT NULL, ADD travail_type VARCHAR(255) NOT NULL, ADD salaire VARCHAR(255) DEFAULT NULL, ADD worktime VARCHAR(255) DEFAULT NULL, ADD job_type VARCHAR(255) NOT NULL, DROP companie_id_id, DROP type_contrat, DROP type_job, DROP salary, DROP work_time, CHANGE description description VARCHAR(255) NOT NULL, CHANGE end_date end_date DATE NOT NULL, CHANGE public_date public_date DATETIME NOT NULL');
        $this->addSql('DROP INDEX IDX_5D26236F8A3C7387 ON companies_profile');
        $this->addSql('ALTER TABLE companies_profile DROP categorie_id_id');
    }
}

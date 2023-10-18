<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231018135551 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_candidate_anonymous (advertisements_id INT NOT NULL, candidate_anonymous_id INT NOT NULL, INDEX IDX_B740D9AB6DB58F3E (advertisements_id), INDEX IDX_B740D9ABCDBF947E (candidate_anonymous_id), PRIMARY KEY(advertisements_id, candidate_anonymous_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE candidate_anonymous (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE advertisements_candidate_anonymous ADD CONSTRAINT FK_B740D9AB6DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_candidate_anonymous ADD CONSTRAINT FK_B740D9ABCDBF947E FOREIGN KEY (candidate_anonymous_id) REFERENCES candidate_anonymous (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE advertisements_candidate_anonymous DROP FOREIGN KEY FK_B740D9AB6DB58F3E');
        $this->addSql('ALTER TABLE advertisements_candidate_anonymous DROP FOREIGN KEY FK_B740D9ABCDBF947E');
        $this->addSql('DROP TABLE advertisements_candidate_anonymous');
        $this->addSql('DROP TABLE candidate_anonymous');
    }
}

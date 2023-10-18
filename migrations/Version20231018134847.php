<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231018134847 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_user_profile (advertisements_id INT NOT NULL, user_profile_id INT NOT NULL, INDEX IDX_AF5221CC6DB58F3E (advertisements_id), INDEX IDX_AF5221CC6B9DD454 (user_profile_id), PRIMARY KEY(advertisements_id, user_profile_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE advertisements_user_profile ADD CONSTRAINT FK_AF5221CC6DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_user_profile ADD CONSTRAINT FK_AF5221CC6B9DD454 FOREIGN KEY (user_profile_id) REFERENCES user_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_userprofile DROP FOREIGN KEY FK_C9E20FF16DB58F3E');
        $this->addSql('ALTER TABLE advertisements_userprofile DROP FOREIGN KEY FK_C9E20FF181863E41');
        $this->addSql('DROP TABLE advertisements_userprofile');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advertisements_userprofile (advertisements_id INT NOT NULL, userprofile_id INT NOT NULL, INDEX IDX_C9E20FF181863E41 (userprofile_id), INDEX IDX_C9E20FF16DB58F3E (advertisements_id), PRIMARY KEY(advertisements_id, userprofile_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE advertisements_userprofile ADD CONSTRAINT FK_C9E20FF16DB58F3E FOREIGN KEY (advertisements_id) REFERENCES advertisements (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_userprofile ADD CONSTRAINT FK_C9E20FF181863E41 FOREIGN KEY (userprofile_id) REFERENCES user_profile (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advertisements_user_profile DROP FOREIGN KEY FK_AF5221CC6DB58F3E');
        $this->addSql('ALTER TABLE advertisements_user_profile DROP FOREIGN KEY FK_AF5221CC6B9DD454');
        $this->addSql('DROP TABLE advertisements_user_profile');
    }
}

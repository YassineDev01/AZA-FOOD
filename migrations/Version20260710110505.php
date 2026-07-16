<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260710110505 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE delivery DROP FOREIGN KEY `FK_3781EC10651EF7D5`');
        $this->addSql('ALTER TABLE delivery ADD CONSTRAINT FK_3781EC10651EF7D5 FOREIGN KEY (delivery_person_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE delivery DROP FOREIGN KEY FK_3781EC10651EF7D5');
        $this->addSql('ALTER TABLE delivery ADD CONSTRAINT `FK_3781EC10651EF7D5` FOREIGN KEY (delivery_person_id) REFERENCES delivery_profile (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260710111304 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE delivery_profile (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(100) NOT NULL, lastname VARCHAR(100) NOT NULL, phone VARCHAR(20) NOT NULL, vehicle_type VARCHAR(50) NOT NULL, is_available TINYINT NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_8B4915D1A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE employee_profile (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(100) NOT NULL, lastname VARCHAR(100) NOT NULL, phone VARCHAR(20) NOT NULL, hire_date DATE NOT NULL, position VARCHAR(100) NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_11BFC00A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE delivery_profile ADD CONSTRAINT FK_8B4915D1A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE employee_profile ADD CONSTRAINT FK_11BFC00A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE delivery_profile DROP FOREIGN KEY FK_8B4915D1A76ED395');
        $this->addSql('ALTER TABLE employee_profile DROP FOREIGN KEY FK_11BFC00A76ED395');
        $this->addSql('DROP TABLE delivery_profile');
        $this->addSql('DROP TABLE employee_profile');
    }
}

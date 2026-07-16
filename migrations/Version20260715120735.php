<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260715120735 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE product_ingredient (product_id INT NOT NULL, ingredient_id INT NOT NULL, INDEX IDX_F8C8275B4584665A (product_id), INDEX IDX_F8C8275B933FE08C (ingredient_id), PRIMARY KEY (product_id, ingredient_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE product_ingredient ADD CONSTRAINT FK_F8C8275B4584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE product_ingredient ADD CONSTRAINT FK_F8C8275B933FE08C FOREIGN KEY (ingredient_id) REFERENCES ingredient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE ingredient DROP FOREIGN KEY `FK_6BAF78704584665A`');
        $this->addSql('DROP INDEX IDX_6BAF78704584665A ON ingredient');
        $this->addSql('ALTER TABLE ingredient ADD image VARCHAR(255) DEFAULT NULL, CHANGE product_id stock INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product_ingredient DROP FOREIGN KEY FK_F8C8275B4584665A');
        $this->addSql('ALTER TABLE product_ingredient DROP FOREIGN KEY FK_F8C8275B933FE08C');
        $this->addSql('DROP TABLE product_ingredient');
        $this->addSql('ALTER TABLE ingredient DROP image, CHANGE stock product_id INT NOT NULL');
        $this->addSql('ALTER TABLE ingredient ADD CONSTRAINT `FK_6BAF78704584665A` FOREIGN KEY (product_id) REFERENCES product (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_6BAF78704584665A ON ingredient (product_id)');
    }
}

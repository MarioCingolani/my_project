<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260326120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create ecommerce tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE product (id SERIAL NOT NULL, sku VARCHAR(64) NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, image VARCHAR(500) NOT NULL, base_price INT NOT NULL, discount_type VARCHAR(20) DEFAULT NULL, discount_value INT DEFAULT NULL, available_quantity INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D34A04AD4E7AF8F ON product (sku)');
        $this->addSql('CREATE TABLE product_quantity_price (id SERIAL NOT NULL, product_id INT NOT NULL, min_quantity INT NOT NULL, max_quantity INT DEFAULT NULL, unit_price INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_34F0A6F24584665A ON product_quantity_price (product_id)');
        $this->addSql('CREATE TABLE cart (id SERIAL NOT NULL, guest_token VARCHAR(100) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BA388B76A19B38B7 ON cart (guest_token)');
        $this->addSql('CREATE TABLE cart_item (id SERIAL NOT NULL, cart_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F0FE25271AD5CDBF ON cart_item (cart_id)');
        $this->addSql('CREATE INDEX IDX_F0FE25274584665A ON cart_item (product_id)');
        $this->addSql('CREATE UNIQUE INDEX cart_product_unique ON cart_item (cart_id, product_id)');
        $this->addSql('CREATE TABLE product_related_product (product_id INT NOT NULL, related_product_id INT NOT NULL, PRIMARY KEY(product_id, related_product_id))');
        $this->addSql('CREATE INDEX IDX_DFBAA54A4584665A ON product_related_product (product_id)');
        $this->addSql('CREATE INDEX IDX_DFBAA54AE7A6A26A ON product_related_product (related_product_id)');
        $this->addSql('ALTER TABLE product_quantity_price ADD CONSTRAINT FK_34F0A6F24584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE cart_item ADD CONSTRAINT FK_F0FE25271AD5CDBF FOREIGN KEY (cart_id) REFERENCES cart (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE cart_item ADD CONSTRAINT FK_F0FE25274584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_related_product ADD CONSTRAINT FK_DFBAA54A4584665A FOREIGN KEY (product_id) REFERENCES product (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE product_related_product ADD CONSTRAINT FK_DFBAA54AE7A6A26A FOREIGN KEY (related_product_id) REFERENCES product (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product_related_product DROP CONSTRAINT FK_DFBAA54A4584665A');
        $this->addSql('ALTER TABLE product_related_product DROP CONSTRAINT FK_DFBAA54AE7A6A26A');
        $this->addSql('ALTER TABLE cart_item DROP CONSTRAINT FK_F0FE25271AD5CDBF');
        $this->addSql('ALTER TABLE cart_item DROP CONSTRAINT FK_F0FE25274584665A');
        $this->addSql('ALTER TABLE product_quantity_price DROP CONSTRAINT FK_34F0A6F24584665A');
        $this->addSql('DROP TABLE product_related_product');
        $this->addSql('DROP TABLE cart_item');
        $this->addSql('DROP TABLE cart');
        $this->addSql('DROP TABLE product_quantity_price');
        $this->addSql('DROP TABLE product');
    }
}

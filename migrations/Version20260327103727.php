<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260327103727 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE orders (transaction_id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, time TIME NOT NULL, quantity INT NOT NULL, price NUMERIC(10, 2) NOT NULL, payment_method VARCHAR(30) NOT NULL, channel VARCHAR(20) NOT NULL, discount_amount NUMERIC(10, 2) NOT NULL, customer_id INT NOT NULL, product_id INT NOT NULL, store_id INT DEFAULT NULL, promotion_id INT DEFAULT NULL, INDEX IDX_E52FFDEE9395C3F3 (customer_id), INDEX IDX_E52FFDEE4584665A (product_id), INDEX IDX_E52FFDEEB092A811 (store_id), INDEX IDX_E52FFDEE139DF194 (promotion_id), PRIMARY KEY (transaction_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE orders ADD CONSTRAINT FK_E52FFDEE9395C3F3 FOREIGN KEY (customer_id) REFERENCES customers (customer_id)');
        $this->addSql('ALTER TABLE orders ADD CONSTRAINT FK_E52FFDEE4584665A FOREIGN KEY (product_id) REFERENCES products (product_id)');
        $this->addSql('ALTER TABLE orders ADD CONSTRAINT FK_E52FFDEEB092A811 FOREIGN KEY (store_id) REFERENCES stores (store_id)');
        $this->addSql('ALTER TABLE orders ADD CONSTRAINT FK_E52FFDEE139DF194 FOREIGN KEY (promotion_id) REFERENCES promotions (promotion_id)');
        $this->addSql('DROP INDEX idx_products_active ON products');
        $this->addSql('DROP INDEX idx_products_name ON products');
        $this->addSql('DROP INDEX idx_products_category ON products');
        $this->addSql('ALTER TABLE products DROP created_at, DROP updated_at, CHANGE product_id product_id INT AUTO_INCREMENT NOT NULL, CHANGE category category VARCHAR(50) NOT NULL, CHANGE ingredients ingredients LONGTEXT DEFAULT NULL, CHANGE seasonal seasonal TINYINT NOT NULL, CHANGE active active TINYINT NOT NULL');
        $this->addSql('DROP INDEX idx_promotions_dates ON promotions');
        $this->addSql('DROP INDEX uq_promotions_code ON promotions');
        $this->addSql('DROP INDEX idx_promotions_active ON promotions');
        $this->addSql('ALTER TABLE promotions DROP promotion_code, DROP description, DROP discount_type, DROP discount_value, DROP start_date, DROP end_date, DROP active, DROP created_at, DROP updated_at, CHANGE promotion_id promotion_id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX idx_stores_city ON stores');
        $this->addSql('DROP INDEX idx_stores_active ON stores');
        $this->addSql('ALTER TABLE stores DROP address_line1, DROP address_line2, DROP city, DROP postal_code, DROP country, DROP phone_number, DROP email, DROP active, DROP created_at, DROP updated_at, CHANGE store_id store_id INT AUTO_INCREMENT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE orders DROP FOREIGN KEY FK_E52FFDEE9395C3F3');
        $this->addSql('ALTER TABLE orders DROP FOREIGN KEY FK_E52FFDEE4584665A');
        $this->addSql('ALTER TABLE orders DROP FOREIGN KEY FK_E52FFDEEB092A811');
        $this->addSql('ALTER TABLE orders DROP FOREIGN KEY FK_E52FFDEE139DF194');
        $this->addSql('DROP TABLE orders');
        $this->addSql('ALTER TABLE products ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, ADD updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, CHANGE product_id product_id INT UNSIGNED AUTO_INCREMENT NOT NULL, CHANGE category category ENUM(\'Viennoiserie\', \'Bread\', \'Pâtisserie\', \'Tarte\') NOT NULL, CHANGE ingredients ingredients TEXT DEFAULT NULL, CHANGE seasonal seasonal TINYINT DEFAULT 0 NOT NULL, CHANGE active active TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('CREATE INDEX idx_products_active ON products (active)');
        $this->addSql('CREATE INDEX idx_products_name ON products (product_name)');
        $this->addSql('CREATE INDEX idx_products_category ON products (category)');
        $this->addSql('ALTER TABLE promotions ADD promotion_code VARCHAR(50) DEFAULT NULL, ADD description TEXT DEFAULT NULL, ADD discount_type ENUM(\'percentage\', \'fixed_amount\') NOT NULL, ADD discount_value NUMERIC(10, 2) NOT NULL, ADD start_date DATE NOT NULL, ADD end_date DATE NOT NULL, ADD active TINYINT DEFAULT 1 NOT NULL, ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, ADD updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, CHANGE promotion_id promotion_id INT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE INDEX idx_promotions_dates ON promotions (start_date, end_date)');
        $this->addSql('CREATE UNIQUE INDEX uq_promotions_code ON promotions (promotion_code)');
        $this->addSql('CREATE INDEX idx_promotions_active ON promotions (active)');
        $this->addSql('ALTER TABLE stores ADD address_line1 VARCHAR(255) NOT NULL, ADD address_line2 VARCHAR(255) DEFAULT NULL, ADD city VARCHAR(100) DEFAULT \'Lyon\' NOT NULL, ADD postal_code VARCHAR(20) NOT NULL, ADD country VARCHAR(100) DEFAULT \'France\' NOT NULL, ADD phone_number VARCHAR(50) DEFAULT NULL, ADD email VARCHAR(255) DEFAULT NULL, ADD active TINYINT DEFAULT 1 NOT NULL, ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, ADD updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, CHANGE store_id store_id INT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE INDEX idx_stores_city ON stores (city)');
        $this->addSql('CREATE INDEX idx_stores_active ON stores (active)');
    }
}

<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260112175855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE computer (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, serial_number VARCHAR(100) NOT NULL, brand VARCHAR(100) NOT NULL, model VARCHAR(100) NOT NULL, processor VARCHAR(100) DEFAULT NULL, ram VARCHAR(50) DEFAULT NULL, storage VARCHAR(50) DEFAULT NULL, purchase_date DATE DEFAULT NULL, location VARCHAR(150) DEFAULT NULL, status VARCHAR(50) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A298A7A6D948EE2 ON computer (serial_number)');
        $this->addSql('CREATE TABLE maintenance_history (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, "action" VARCHAR(100) NOT NULL, description CLOB NOT NULL, created_at DATETIME NOT NULL, created_by VARCHAR(150) NOT NULL, maintenance_request_id INTEGER NOT NULL, CONSTRAINT FK_5E4C35D96539382B FOREIGN KEY (maintenance_request_id) REFERENCES maintenance_request (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_5E4C35D96539382B ON maintenance_history (maintenance_request_id)');
        $this->addSql('CREATE TABLE maintenance_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description CLOB NOT NULL, priority VARCHAR(50) NOT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, completed_at DATETIME DEFAULT NULL, estimated_cost NUMERIC(10, 2) DEFAULT NULL, requester_id INTEGER NOT NULL, computer_id INTEGER NOT NULL, technician_id INTEGER DEFAULT NULL, CONSTRAINT FK_4261CA0DED442CF4 FOREIGN KEY (requester_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_4261CA0DA426D518 FOREIGN KEY (computer_id) REFERENCES computer (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_4261CA0DE6C5D496 FOREIGN KEY (technician_id) REFERENCES technician (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_4261CA0DED442CF4 ON maintenance_request (requester_id)');
        $this->addSql('CREATE INDEX IDX_4261CA0DA426D518 ON maintenance_request (computer_id)');
        $this->addSql('CREATE INDEX IDX_4261CA0DE6C5D496 ON maintenance_request (technician_id)');
        $this->addSql('CREATE TABLE technician (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(20) DEFAULT NULL, specialization VARCHAR(100) NOT NULL, is_available BOOLEAN NOT NULL)');
        $this->addSql('CREATE TABLE "user" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE computer');
        $this->addSql('DROP TABLE maintenance_history');
        $this->addSql('DROP TABLE maintenance_request');
        $this->addSql('DROP TABLE technician');
        $this->addSql('DROP TABLE "user"');
    }
}

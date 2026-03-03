<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260218222129 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add createdAt field to Project and Contract tables';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // Add created_at columns as nullable first
        $this->addSql('ALTER TABLE contract ADD created_at DATETIME NULL');
        $this->addSql('ALTER TABLE project ADD created_at DATETIME NULL');
        
        // Set default value for existing records (use current timestamp or start_date)
        $this->addSql('UPDATE contract SET created_at = COALESCE(contract_date, NOW())');
        $this->addSql('UPDATE project SET created_at = COALESCE(start_date, NOW())');
        
        // Make columns NOT NULL after setting values
        $this->addSql('ALTER TABLE contract MODIFY created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE project MODIFY created_at DATETIME NOT NULL');
        
        $this->addSql('ALTER TABLE location CHANGE french_department_id french_department_id VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE location CHANGE french_department_id french_department_id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE project DROP created_at');
        $this->addSql('CREATE INDEX idx_project_title ON project (title)');
        $this->addSql('CREATE INDEX idx_project_description ON project (description(100))');
        $this->addSql('CREATE INDEX idx_project_start_date ON project (start_date)');
        $this->addSql('CREATE INDEX idx_project_event ON project (event_id, start_date)');
        $this->addSql('CREATE INDEX idx_project_applicant ON project (applicant_id)');
        $this->addSql('CREATE INDEX idx_user_lastname ON user (last_name)');
        $this->addSql('CREATE INDEX idx_user_firstname ON user (first_name)');
        $this->addSql('CREATE INDEX idx_user_email ON user (email)');
        $this->addSql('CREATE INDEX idx_user_username ON user (username)');
        $this->addSql('ALTER TABLE contract DROP created_at');
    }
}

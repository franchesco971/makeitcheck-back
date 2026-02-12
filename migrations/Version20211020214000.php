<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211020214000 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE benefit (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contract (id INT AUTO_INCREMENT NOT NULL, model_contract_id INT NOT NULL, event_id INT NOT NULL, benefit_id INT DEFAULT NULL, status INT NOT NULL, score DOUBLE PRECISION DEFAULT NULL, contract_date DATETIME DEFAULT NULL, request_date DATETIME NOT NULL, INDEX IDX_E98F28594B74D911 (model_contract_id), INDEX IDX_E98F285971F7E88B (event_id), INDEX IDX_E98F2859B517B89 (benefit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE file (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, name VARCHAR(255) NOT NULL, original_name VARCHAR(255) NOT NULL, extension VARCHAR(255) NOT NULL, size INT NOT NULL, file_type INT NOT NULL, INDEX IDX_8C9F3610A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE french_department (id VARCHAR(255) NOT NULL, region_id VARCHAR(255) DEFAULT NULL, label VARCHAR(255) NOT NULL, INDEX IDX_2BB1AA7898260155 (region_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE french_region (id VARCHAR(255) NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE job (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE link (id INT AUTO_INCREMENT NOT NULL, social_network_id INT NOT NULL, user_id INT NOT NULL, url VARCHAR(255) NOT NULL, INDEX IDX_36AC99F1FA413953 (social_network_id), INDEX IDX_36AC99F1A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE location (id INT AUTO_INCREMENT NOT NULL, french_department_id VARCHAR(255) NOT NULL, address VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, zipcode VARCHAR(255) DEFAULT NULL, country VARCHAR(255) NOT NULL, INDEX IDX_5E9E89CBD42D2B8A (french_department_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE location_rate (location_id INT NOT NULL, rate_id INT NOT NULL, INDEX IDX_5FE88A7964D218E (location_id), INDEX IDX_5FE88A79BC999F9F (rate_id), PRIMARY KEY(location_id, rate_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE model_contract (id INT AUTO_INCREMENT NOT NULL, file VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE project (id INT AUTO_INCREMENT NOT NULL, applicant_id INT NOT NULL, event_id INT NOT NULL, location_id INT DEFAULT NULL, deadline_date DATETIME NOT NULL, status INT NOT NULL, updated_at DATETIME DEFAULT NULL, start_date DATETIME NOT NULL, end_date DATETIME NOT NULL, description LONGTEXT NOT NULL, transport_free TINYINT(1) NOT NULL, INDEX IDX_2FB3D0EE97139001 (applicant_id), INDEX IDX_2FB3D0EE71F7E88B (event_id), INDEX IDX_2FB3D0EE64D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE rate (id INT AUTO_INCREMENT NOT NULL, provider_id INT NOT NULL, benefit_id INT NOT NULL, hour_rate DOUBLE PRECISION NOT NULL, day_rate DOUBLE PRECISION NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, INDEX IDX_DFEC3F39A53A8AA (provider_id), INDEX IDX_DFEC3F39B517B89 (benefit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE social_network (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, job_id INT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, username VARCHAR(255) DEFAULT NULL, phone_number VARCHAR(255) DEFAULT NULL, is_visible TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), INDEX IDX_8D93D649BE04EA9 (job_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F28594B74D911 FOREIGN KEY (model_contract_id) REFERENCES model_contract (id)');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F285971F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F2859B517B89 FOREIGN KEY (benefit_id) REFERENCES benefit (id)');
        $this->addSql('ALTER TABLE file ADD CONSTRAINT FK_8C9F3610A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE french_department ADD CONSTRAINT FK_2BB1AA7898260155 FOREIGN KEY (region_id) REFERENCES french_region (id)');
        $this->addSql('ALTER TABLE link ADD CONSTRAINT FK_36AC99F1FA413953 FOREIGN KEY (social_network_id) REFERENCES social_network (id)');
        $this->addSql('ALTER TABLE link ADD CONSTRAINT FK_36AC99F1A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CBD42D2B8A FOREIGN KEY (french_department_id) REFERENCES french_department (id)');
        $this->addSql('ALTER TABLE location_rate ADD CONSTRAINT FK_5FE88A7964D218E FOREIGN KEY (location_id) REFERENCES location (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE location_rate ADD CONSTRAINT FK_5FE88A79BC999F9F FOREIGN KEY (rate_id) REFERENCES rate (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EE97139001 FOREIGN KEY (applicant_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EE71F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EE64D218E FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('ALTER TABLE rate ADD CONSTRAINT FK_DFEC3F39A53A8AA FOREIGN KEY (provider_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE rate ADD CONSTRAINT FK_DFEC3F39B517B89 FOREIGN KEY (benefit_id) REFERENCES benefit (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649BE04EA9 FOREIGN KEY (job_id) REFERENCES job (id)');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F2859B517B89');
        $this->addSql('ALTER TABLE rate DROP FOREIGN KEY FK_DFEC3F39B517B89');
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F285971F7E88B');
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EE71F7E88B');
        $this->addSql('ALTER TABLE location DROP FOREIGN KEY FK_5E9E89CBD42D2B8A');
        $this->addSql('ALTER TABLE french_department DROP FOREIGN KEY FK_2BB1AA7898260155');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649BE04EA9');
        $this->addSql('ALTER TABLE location_rate DROP FOREIGN KEY FK_5FE88A7964D218E');
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EE64D218E');
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F28594B74D911');
        $this->addSql('ALTER TABLE location_rate DROP FOREIGN KEY FK_5FE88A79BC999F9F');
        $this->addSql('ALTER TABLE link DROP FOREIGN KEY FK_36AC99F1FA413953');
        $this->addSql('ALTER TABLE file DROP FOREIGN KEY FK_8C9F3610A76ED395');
        $this->addSql('ALTER TABLE link DROP FOREIGN KEY FK_36AC99F1A76ED395');
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EE97139001');
        $this->addSql('ALTER TABLE rate DROP FOREIGN KEY FK_DFEC3F39A53A8AA');
        $this->addSql('DROP TABLE benefit');
        $this->addSql('DROP TABLE contract');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE file');
        $this->addSql('DROP TABLE french_department');
        $this->addSql('DROP TABLE french_region');
        $this->addSql('DROP TABLE job');
        $this->addSql('DROP TABLE link');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE location_rate');
        $this->addSql('DROP TABLE model_contract');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE rate');
        $this->addSql('DROP TABLE social_network');
        $this->addSql('DROP TABLE user');
    }
}

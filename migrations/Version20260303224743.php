<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260303224743 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE request ADD yousign_signature_request_id VARCHAR(255) DEFAULT NULL, ADD yousign_document_id VARCHAR(255) DEFAULT NULL, ADD yousign_status VARCHAR(50) DEFAULT NULL, ADD signed_document_url VARCHAR(500) DEFAULT NULL, ADD signed_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE request DROP yousign_signature_request_id, DROP yousign_document_id, DROP yousign_status, DROP signed_document_url, DROP signed_at');
    }
}

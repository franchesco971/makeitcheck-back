<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221012155305 extends AbstractMigration
{
    public function getDescription() : string
    {
        return '';
    }

    public function up(Schema $schema) : void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F285971F7E88B');
        $this->addSql('DROP INDEX IDX_E98F285971F7E88B ON contract');
        $this->addSql('ALTER TABLE contract ADD provider_id INT DEFAULT NULL, CHANGE event_id project_id INT NOT NULL');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F2859166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F2859A53A8AA FOREIGN KEY (provider_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_E98F2859166D1F9C ON contract (project_id)');
        $this->addSql('CREATE INDEX IDX_E98F2859A53A8AA ON contract (provider_id)');
    }

    public function down(Schema $schema) : void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F2859166D1F9C');
        $this->addSql('ALTER TABLE contract DROP FOREIGN KEY FK_E98F2859A53A8AA');
        $this->addSql('DROP INDEX IDX_E98F2859166D1F9C ON contract');
        $this->addSql('DROP INDEX IDX_E98F2859A53A8AA ON contract');
        $this->addSql('ALTER TABLE contract DROP provider_id, CHANGE project_id event_id INT NOT NULL');
        $this->addSql('ALTER TABLE contract ADD CONSTRAINT FK_E98F285971F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_E98F285971F7E88B ON contract (event_id)');
    }
}

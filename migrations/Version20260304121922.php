<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260304121922 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE term DROP FOREIGN KEY `FK_A50FE78D8C4FC193`');
        $this->addSql('DROP INDEX IDX_A50FE78D8C4FC193 ON term');
        $this->addSql('ALTER TABLE term CHANGE instructor_id worker_id INT NOT NULL');
        $this->addSql('ALTER TABLE term ADD CONSTRAINT FK_A50FE78D6B20BA36 FOREIGN KEY (worker_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_A50FE78D6B20BA36 ON term (worker_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE term DROP FOREIGN KEY FK_A50FE78D6B20BA36');
        $this->addSql('DROP INDEX IDX_A50FE78D6B20BA36 ON term');
        $this->addSql('ALTER TABLE term CHANGE worker_id instructor_id INT NOT NULL');
        $this->addSql('ALTER TABLE term ADD CONSTRAINT `FK_A50FE78D8C4FC193` FOREIGN KEY (instructor_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_A50FE78D8C4FC193 ON term (instructor_id)');
    }
}

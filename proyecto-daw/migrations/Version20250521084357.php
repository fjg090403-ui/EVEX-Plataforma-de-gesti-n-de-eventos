<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250521084357 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP FOREIGN KEY FK_47860B0553C8D32C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD CONSTRAINT FK_47860B0553C8D32C FOREIGN KEY (propietario_id) REFERENCES usuario (id) ON DELETE CASCADE
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP FOREIGN KEY FK_47860B0553C8D32C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD CONSTRAINT FK_47860B0553C8D32C FOREIGN KEY (propietario_id) REFERENCES usuario (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
    }
}

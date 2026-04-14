<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250521084126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE notificacion (id INT AUTO_INCREMENT NOT NULL, admin_id INT NOT NULL, contenido VARCHAR(255) NOT NULL, leida TINYINT(1) NOT NULL, fecha DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_729A19EC642B8210 (admin_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE notificacion ADD CONSTRAINT FK_729A19EC642B8210 FOREIGN KEY (admin_id) REFERENCES usuario (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE notificacion DROP FOREIGN KEY FK_729A19EC642B8210
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE notificacion
        SQL);
    }
}

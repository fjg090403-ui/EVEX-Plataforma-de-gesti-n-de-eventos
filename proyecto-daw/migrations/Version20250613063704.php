<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250613063704 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE categoria (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, descripcion LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE evento (id INT AUTO_INCREMENT NOT NULL, categoria_id INT NOT NULL, propietario_id INT NOT NULL, nombre VARCHAR(255) NOT NULL, descripcion LONGTEXT NOT NULL, aforo INT NOT NULL, fecha DATE NOT NULL, ciudad VARCHAR(255) DEFAULT NULL, localidad VARCHAR(255) DEFAULT NULL, introduccion VARCHAR(255) DEFAULT NULL, INDEX IDX_47860B053397707A (categoria_id), INDEX IDX_47860B0553C8D32C (propietario_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE notificacion (id INT AUTO_INCREMENT NOT NULL, admin_id INT NOT NULL, contenido VARCHAR(255) NOT NULL, leida TINYINT(1) NOT NULL, fecha DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_729A19EC642B8210 (admin_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE usuario (id INT AUTO_INCREMENT NOT NULL, usuario VARCHAR(255) NOT NULL, correo_electronico VARCHAR(255) NOT NULL, contrasena VARCHAR(255) NOT NULL, fecha_nacimiento DATE NOT NULL, dni VARCHAR(255) NOT NULL, administrador TINYINT(1) NOT NULL, super_admin TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_2265B05D2265B05D (usuario), UNIQUE INDEX UNIQ_2265B05DAE7A59DA (correo_electronico), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE usuario_evento (usuario_id INT NOT NULL, evento_id INT NOT NULL, INDEX IDX_BD94E80CDB38439E (usuario_id), INDEX IDX_BD94E80C87A5F842 (evento_id), PRIMARY KEY(usuario_id, evento_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD CONSTRAINT FK_47860B053397707A FOREIGN KEY (categoria_id) REFERENCES categoria (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD CONSTRAINT FK_47860B0553C8D32C FOREIGN KEY (propietario_id) REFERENCES usuario (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE notificacion ADD CONSTRAINT FK_729A19EC642B8210 FOREIGN KEY (admin_id) REFERENCES usuario (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario_evento ADD CONSTRAINT FK_BD94E80CDB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario_evento ADD CONSTRAINT FK_BD94E80C87A5F842 FOREIGN KEY (evento_id) REFERENCES evento (id) ON DELETE CASCADE
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP FOREIGN KEY FK_47860B053397707A
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP FOREIGN KEY FK_47860B0553C8D32C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE notificacion DROP FOREIGN KEY FK_729A19EC642B8210
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario_evento DROP FOREIGN KEY FK_BD94E80CDB38439E
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario_evento DROP FOREIGN KEY FK_BD94E80C87A5F842
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE categoria
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE evento
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE notificacion
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE usuario
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE usuario_evento
        SQL);
    }
}

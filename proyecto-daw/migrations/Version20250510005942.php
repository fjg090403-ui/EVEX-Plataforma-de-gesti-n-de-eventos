<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250510005942 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD propietario_id INT NOT NULL, ADD ciudad VARCHAR(255) DEFAULT NULL, ADD localidad VARCHAR(255) DEFAULT NULL, ADD introduccion VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento ADD CONSTRAINT FK_47860B0553C8D32C FOREIGN KEY (propietario_id) REFERENCES usuario (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_47860B0553C8D32C ON evento (propietario_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario CHANGE contraseña contrasena VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_2265B05D2265B05D ON usuario (usuario)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_2265B05DAE7A59DA ON usuario (correo_electronico)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP FOREIGN KEY FK_47860B0553C8D32C
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_47860B0553C8D32C ON evento
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evento DROP propietario_id, DROP ciudad, DROP localidad, DROP introduccion
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_2265B05D2265B05D ON usuario
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_2265B05DAE7A59DA ON usuario
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE usuario CHANGE contrasena contraseña VARCHAR(255) NOT NULL
        SQL);
    }
}

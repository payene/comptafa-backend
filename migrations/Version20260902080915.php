<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260902080915 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__compte_compta AS SELECT id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id FROM compte_compta');
        $this->addSql('DROP TABLE compte_compta');
        $this->addSql('CREATE TABLE compte_compta (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(20) NOT NULL, libelle VARCHAR(255) NOT NULL, nature_compte VARCHAR(50) DEFAULT NULL, type_compte VARCHAR(20) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL, classe_compta_id INTEGER NOT NULL, compte_parent_id INTEGER DEFAULT NULL, CONSTRAINT FK_1202CF4E4CF3B150 FOREIGN KEY (classe_compta_id) REFERENCES classe_compta (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_1202CF4EB1F4F442 FOREIGN KEY (compte_parent_id) REFERENCES compte_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO compte_compta (id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id) SELECT id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id FROM __temp__compte_compta');
        $this->addSql('DROP TABLE __temp__compte_compta');
        $this->addSql('CREATE INDEX IDX_1202CF4E4CF3B150 ON compte_compta (classe_compta_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1202CF4EF55AE19E ON compte_compta (numero)');
        $this->addSql('CREATE INDEX IDX_1202CF4EB1F4F442 ON compte_compta (compte_parent_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__compte_compta AS SELECT id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id FROM compte_compta');
        $this->addSql('DROP TABLE compte_compta');
        $this->addSql('CREATE TABLE compte_compta (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(20) NOT NULL, libelle VARCHAR(255) NOT NULL, nature_compte VARCHAR(50) DEFAULT NULL, type_compte VARCHAR(20) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL, classe_compta_id INTEGER NOT NULL, CONSTRAINT FK_1202CF4E4CF3B150 FOREIGN KEY (classe_compta_id) REFERENCES classe_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO compte_compta (id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id) SELECT id, numero, libelle, nature_compte, type_compte, est_actif, classe_compta_id FROM __temp__compte_compta');
        $this->addSql('DROP TABLE __temp__compte_compta');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1202CF4EF55AE19E ON compte_compta (numero)');
        $this->addSql('CREATE INDEX IDX_1202CF4E4CF3B150 ON compte_compta (classe_compta_id)');
    }
}

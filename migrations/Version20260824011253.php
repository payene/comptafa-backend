<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260824011253 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE classe_compta (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(10) NOT NULL, libelle VARCHAR(255) NOT NULL, nature VARCHAR(50) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_E0D059B3F55AE19E ON classe_compta (numero)');
        $this->addSql('CREATE TABLE compte_compta (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(20) NOT NULL, libelle VARCHAR(255) NOT NULL, nature_compte VARCHAR(50) DEFAULT NULL, type_compte VARCHAR(20) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL, classe_compta_id INTEGER NOT NULL, CONSTRAINT FK_1202CF4E4CF3B150 FOREIGN KEY (classe_compta_id) REFERENCES classe_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1202CF4EF55AE19E ON compte_compta (numero)');
        $this->addSql('CREATE INDEX IDX_1202CF4E4CF3B150 ON compte_compta (classe_compta_id)');
        $this->addSql('CREATE TABLE entreprise (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, raison_sociale VARCHAR(255) NOT NULL, adresse VARCHAR(255) DEFAULT NULL, email VARCHAR(100) DEFAULT NULL, telephone VARCHAR(20) DEFAULT NULL, responsable_nom VARCHAR(100) DEFAULT NULL, responsable_prenom VARCHAR(100) DEFAULT NULL, siret VARCHAR(20) DEFAULT NULL, code_nif VARCHAR(50) DEFAULT NULL, est_active BOOLEAN DEFAULT 1 NOT NULL, date_creation DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE exercice (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, est_actif BOOLEAN DEFAULT 0 NOT NULL, est_clos BOOLEAN DEFAULT 0 NOT NULL, date_creation DATETIME NOT NULL, date_cloture DATETIME DEFAULT NULL, entreprise_id INTEGER NOT NULL, CONSTRAINT FK_E418C74DA4AEAFEA FOREIGN KEY (entreprise_id) REFERENCES entreprise (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_E418C74DA4AEAFEA ON exercice (entreprise_id)');
        $this->addSql('CREATE TABLE ligne_operation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, designation VARCHAR(255) NOT NULL, montant DOUBLE PRECISION NOT NULL, ordre INTEGER NOT NULL, valide BOOLEAN DEFAULT 0 NOT NULL, piece_id INTEGER NOT NULL, type_operation_id INTEGER DEFAULT NULL, CONSTRAINT FK_D664A9E5C40FCFA8 FOREIGN KEY (piece_id) REFERENCES piece (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_D664A9E5C3EF8F86 FOREIGN KEY (type_operation_id) REFERENCES type_operation (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_D664A9E5C40FCFA8 ON ligne_operation (piece_id)');
        $this->addSql('CREATE INDEX IDX_D664A9E5C3EF8F86 ON ligne_operation (type_operation_id)');
        $this->addSql('CREATE TABLE mouvement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, sens VARCHAR(20) NOT NULL, montant DOUBLE PRECISION NOT NULL, valide BOOLEAN DEFAULT 0 NOT NULL, compte_compta_id INTEGER NOT NULL, ligne_operation_id INTEGER NOT NULL, CONSTRAINT FK_5B51FC3EBE29CF45 FOREIGN KEY (compte_compta_id) REFERENCES compte_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_5B51FC3EFC72754C FOREIGN KEY (ligne_operation_id) REFERENCES ligne_operation (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_5B51FC3EBE29CF45 ON mouvement (compte_compta_id)');
        $this->addSql('CREATE INDEX IDX_5B51FC3EFC72754C ON mouvement (ligne_operation_id)');
        $this->addSql('CREATE TABLE piece (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(50) NOT NULL, date_piece DATE NOT NULL, montant_total DOUBLE PRECISION NOT NULL, chemin_fichier VARCHAR(255) DEFAULT NULL, date_saisie DATETIME NOT NULL, valide BOOLEAN DEFAULT 0 NOT NULL, synchronise BOOLEAN DEFAULT 0 NOT NULL, exercice_id INTEGER NOT NULL, type_journal_id INTEGER NOT NULL, CONSTRAINT FK_44CA0B2389D40298 FOREIGN KEY (exercice_id) REFERENCES exercice (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_44CA0B235A8D5E27 FOREIGN KEY (type_journal_id) REFERENCES type_journal (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_44CA0B2389D40298 ON piece (exercice_id)');
        $this->addSql('CREATE INDEX IDX_44CA0B235A8D5E27 ON piece (type_journal_id)');
        $this->addSql('CREATE TABLE test (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL)');
        $this->addSql('CREATE TABLE type_journal (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, description VARCHAR(255) DEFAULT NULL, code VARCHAR(20) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL)');
        $this->addSql('CREATE TABLE type_operation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, description VARCHAR(255) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL, compte_debit_id INTEGER NOT NULL, compte_credit_id INTEGER NOT NULL, CONSTRAINT FK_AD47E77DC6FE1113 FOREIGN KEY (compte_debit_id) REFERENCES compte_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_AD47E77DD8811CB FOREIGN KEY (compte_credit_id) REFERENCES compte_compta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_AD47E77DC6FE1113 ON type_operation (compte_debit_id)');
        $this->addSql('CREATE INDEX IDX_AD47E77DD8811CB ON type_operation (compte_credit_id)');
        $this->addSql('CREATE TABLE user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles CLOB NOT NULL, nom VARCHAR(100) DEFAULT NULL, prenom VARCHAR(100) DEFAULT NULL, est_actif BOOLEAN DEFAULT 1 NOT NULL, entreprise_id INTEGER DEFAULT NULL, CONSTRAINT FK_8D93D649A4AEAFEA FOREIGN KEY (entreprise_id) REFERENCES entreprise (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON user (email)');
        $this->addSql('CREATE INDEX IDX_8D93D649A4AEAFEA ON user (entreprise_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE classe_compta');
        $this->addSql('DROP TABLE compte_compta');
        $this->addSql('DROP TABLE entreprise');
        $this->addSql('DROP TABLE exercice');
        $this->addSql('DROP TABLE ligne_operation');
        $this->addSql('DROP TABLE mouvement');
        $this->addSql('DROP TABLE piece');
        $this->addSql('DROP TABLE test');
        $this->addSql('DROP TABLE type_journal');
        $this->addSql('DROP TABLE type_operation');
        $this->addSql('DROP TABLE user');
    }
}

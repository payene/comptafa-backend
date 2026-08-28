<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260828003546 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE piece ADD COLUMN deleted_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__piece AS SELECT id, numero, date_piece, montant_total, chemin_fichier, date_saisie, valide, synchronise, exercice_id, type_journal_id FROM piece');
        $this->addSql('DROP TABLE piece');
        $this->addSql('CREATE TABLE piece (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, numero VARCHAR(50) NOT NULL, date_piece DATE NOT NULL, montant_total DOUBLE PRECISION NOT NULL, chemin_fichier VARCHAR(255) DEFAULT NULL, date_saisie DATETIME NOT NULL, valide BOOLEAN DEFAULT 0 NOT NULL, synchronise BOOLEAN DEFAULT 0 NOT NULL, exercice_id INTEGER NOT NULL, type_journal_id INTEGER NOT NULL, CONSTRAINT FK_44CA0B2389D40298 FOREIGN KEY (exercice_id) REFERENCES exercice (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_44CA0B235A8D5E27 FOREIGN KEY (type_journal_id) REFERENCES type_journal (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO piece (id, numero, date_piece, montant_total, chemin_fichier, date_saisie, valide, synchronise, exercice_id, type_journal_id) SELECT id, numero, date_piece, montant_total, chemin_fichier, date_saisie, valide, synchronise, exercice_id, type_journal_id FROM __temp__piece');
        $this->addSql('DROP TABLE __temp__piece');
        $this->addSql('CREATE INDEX IDX_44CA0B2389D40298 ON piece (exercice_id)');
        $this->addSql('CREATE INDEX IDX_44CA0B235A8D5E27 ON piece (type_journal_id)');
    }
}

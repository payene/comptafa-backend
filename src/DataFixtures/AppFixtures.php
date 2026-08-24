<?php

namespace App\DataFixtures;

use App\Entity\ClasseCompta;
use App\Entity\CompteCompta;
use App\Entity\Entreprise;
use App\Entity\Exercice;
use App\Entity\TypeJournal;
use App\Entity\TypeOperation;
use App\Entity\Piece;
use App\Entity\LigneOperation;
use App\Entity\Mouvement;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // ============================================================
        // 1. USER
        // ============================================================
        $user = new User();
        $user->setEmail('admin'. uniqid().'@example.com');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
        $user->setRoles(['ROLE_ADMIN']);
        $manager->persist($user);
        echo "✅ Utilisateur admin@example.com / password créé\n";

        // ============================================================
        // 2. ENTREPRISE
        // ============================================================
        $entreprise = new Entreprise();
        $entreprise->setRaisonSociale('Comptafa Demo');
        $entreprise->setAdresse($faker->address());
        $entreprise->setEmail('contact@comptafa.com');
        $entreprise->setTelephone($faker->phoneNumber());
        $entreprise->setResponsableNom($faker->lastName());
        $entreprise->setResponsablePrenom($faker->firstName());
        $entreprise->setSiret($faker->numerify('##############'));
        $entreprise->setCodeNif('6201Z');
        $entreprise->setEstActive(true);
        $manager->persist($entreprise);

        // ============================================================
        // 3. EXERCICES
        // ============================================================
        $exercice2024 = new Exercice();
        $exercice2024->setNom('2024');
        $exercice2024->setDateDebut(new \DateTime('2024-01-01'));
        $exercice2024->setDateFin(new \DateTime('2024-12-31'));
        $exercice2024->setEstActif(true);
        $exercice2024->setEstClos(false);
        $exercice2024->setEntreprise($entreprise);
        $manager->persist($exercice2024);

        $exercice2025 = new Exercice();
        $exercice2025->setNom('2025');
        $exercice2025->setDateDebut(new \DateTime('2025-01-01'));
        $exercice2025->setDateFin(new \DateTime('2025-12-31'));
        $exercice2025->setEstActif(false);
        $exercice2025->setEstClos(false);
        $exercice2025->setEntreprise($entreprise);
        $manager->persist($exercice2025);

        // ============================================================
        // 4. CLASSES COMPTABLES
        // ============================================================
        $classeData = [
            ['1', 'Capital et réserves', 'Passif'],
            ['2', 'Immobilisations', 'Actif'],
            ['3', 'Stocks et en-cours', 'Actif'],
            ['4', 'Créances et dettes', 'Actif/Passif'],
            ['5', 'Trésorerie', 'Actif'],
            ['6', 'Charges', 'Charge'],
            ['7', 'Produits', 'Produit'],
            ['8', 'Comptes spéciaux', 'Divers'],
            ['9', 'Engagements hors bilan', 'Divers'],
        ];

        $classes = [];
        foreach ($classeData as $data) {
            $classe = new ClasseCompta();
            $classe->setNumero($data[0]);
            $classe->setLibelle($data[1]);
            $classe->setNature($data[2]);
            $classe->setEstActif(true);
            $manager->persist($classe);
            $classes[$data[0]] = $classe;
        }

        // ============================================================
        // 5. COMPTES COMPTABLES
        // ============================================================
        $compteData = [
            ['101', 'Capital social', 'Passif', '1'],
            ['201', 'Fonds commercial', 'Actif', '2'],
            ['301', 'Stocks de matières premières', 'Actif', '3'],
            ['401', 'Fournisseurs', 'Actif/Passif', '4'],
            ['411', 'Clients', 'Actif/Passif', '4'],
            ['512', 'Banques', 'Actif', '5'],
            ['6061', 'Achats de matières premières', 'Charge', '6'],
            ['7071', 'Ventes de marchandises', 'Produit', '7'],
        ];

        $comptes = [];
        foreach ($compteData as $data) {
            $compte = new CompteCompta();
            $compte->setNumero($data[0]);
            $compte->setLibelle($data[1]);
            $compte->setNatureCompte($data[2]);
            $compte->setClasseCompta($classes[$data[3]]);
            $compte->setEstActif(true);
            $manager->persist($compte);
            $comptes[$data[0]] = $compte;
        }

        // ============================================================
        // 6. TYPES DE JOURNAL
        // ============================================================
        $journalData = [
            ['Ventes', 'Journal des ventes de marchandises', 'VEN'],
            ['Achats', 'Journal des achats de biens et services', 'ACH'],
            ['Banque', 'Opérations bancaires', 'BAN'],
            ['Trésorerie', 'Mouvements de caisse', 'TRE'],
            ['Opérations Diverses', 'Ajustements et corrections', 'DIV'],
            ['Immobilisations', 'Acquisitions et cessions', 'IMM'],
            ['Paie', 'Salaires et charges sociales', 'PAI'],
        ];

        $journaux = [];
        foreach ($journalData as $data) {
            $journal = new TypeJournal();
            $journal->setNom($data[0]);
            $journal->setDescription($data[1]);
            $journal->setCode($data[2]);
            $journal->setEstActif(true);
            $manager->persist($journal);
            $journaux[$data[0]] = $journal;
        }

        // ============================================================
        // 7. TYPES D'OPÉRATION
        // ============================================================
        $operationData = [
            ['Achat de marchandises', 'Achat standard', '6061', '401'],
            ['Vente de marchandises', 'Vente standard', '411', '7071'],
            ['Paiement fournisseur', 'Paiement', '401', '512'],
            ['Encaissement client', 'Encaissement', '512', '411'],
        ];

        $typeOperations = [];
        foreach ($operationData as $data) {
            $operation = new TypeOperation();
            $operation->setNom($data[0]);
            $operation->setDescription($data[1]);
            $operation->setCompteDebit($comptes[$data[2]]);
            $operation->setCompteCredit($comptes[$data[3]]);
            $operation->setEstActif(true);
            $manager->persist($operation);
            $typeOperations[] = $operation;
        }

        $manager->flush(); // <--- Premier flush pour créer les références

        // ============================================================
        // 8. PIÈCES
        // ============================================================
        for ($i = 1; $i <= 50; $i++) {
            $piece = new Piece();
            $piece->setNumero('FAC-' . date('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT));
            $piece->setDatePiece($faker->dateTimeBetween('-6 months', 'now'));
            $piece->setMontantTotal(0);
            $piece->setValide($faker->boolean(60));
            $piece->setSynchronise($faker->boolean(40));
            $piece->setExercice($exercice2024);
            $piece->setTypeJournal($faker->randomElement($journaux));

            $manager->persist($piece);
        }

        $manager->flush(); // <--- Deuxième flush pour créer les pièces

        // ============================================================
        // 9. LIGNES D'OPÉRATION ET MOUVEMENTS
        // ============================================================
        $pieces = $manager->createQuery('SELECT p FROM App\Entity\Piece p')->getResult();

        foreach ($pieces as $piece) {
            $nbLignes = $faker->numberBetween(1, 3);
            $total = 0;

            for ($i = 1; $i <= $nbLignes; $i++) {
                $ligne = new LigneOperation();
                $ligne->setDesignation($faker->sentence(3));
                $ligne->setMontant($faker->randomFloat(2, 50, 1000));
                $ligne->setOrdre($i);
                $ligne->setValide($piece->isValide());

                if ($faker->boolean(70) && count($typeOperations) > 0) {
                    $ligne->setTypeOperation($faker->randomElement($typeOperations));
                }

                $ligne->setPiece($piece);
                $manager->persist($ligne);

                $total += $ligne->getMontant();

                // Mouvements
                if ($ligne->getTypeOperation()) {
                    $compteDebit = $ligne->getTypeOperation()->getCompteDebit();
                    $compteCredit = $ligne->getTypeOperation()->getCompteCredit();
                } else {
                    $compteDebit = $faker->randomElement($comptes);
                    $compteCredit = $faker->randomElement($comptes);
                }

                $mouvementDebit = new Mouvement();
                $mouvementDebit->setSens('debit');
                $mouvementDebit->setMontant($ligne->getMontant());
                $mouvementDebit->setCompteCompta($compteDebit);
                $mouvementDebit->setValide($ligne->isValide());
                $mouvementDebit->setLigneOperation($ligne);
                $manager->persist($mouvementDebit);

                $mouvementCredit = new Mouvement();
                $mouvementCredit->setSens('credit');
                $mouvementCredit->setMontant($ligne->getMontant());
                $mouvementCredit->setCompteCompta($compteCredit);
                $mouvementCredit->setValide($ligne->isValide());
                $mouvementCredit->setLigneOperation($ligne);
                $manager->persist($mouvementCredit);
            }

            $piece->setMontantTotal($total);
            $manager->persist($piece);
        }

        $manager->flush();

        echo "✅ Toutes les données ont été chargées avec succès !\n";
    }
}

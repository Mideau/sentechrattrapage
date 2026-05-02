<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Contrat;
use App\Entity\Conge;
use App\Entity\Departement;
use App\Entity\Employe;
use App\Entity\Evaluation;
use App\Entity\Poste;
use App\Enum\StatutCongeEnum;
use App\Enum\TypeContratEnum;
use App\Enum\TypeCongeEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $departements = $this->loadDepartements($manager);
        $postes = $this->loadPostes($manager);
        $this->loadEmployes($manager, $departements, $postes);

        $manager->flush();
    }

    /** @return Departement[] */
    private function loadDepartements(ObjectManager $manager): array
    {
        $data = [
            ['Informatique',       'INFO', 500_000.0],
            ['Ressources Humaines','RH',   200_000.0],
            ['Finance',            'FIN',  300_000.0],
            ['Commercial',         'COM',  250_000.0],
            ['Direction',          'DIR',  600_000.0],
        ];

        $departements = [];
        foreach ($data as [$nom, $code, $budget]) {
            $dept = (new Departement())
                ->setNom($nom)
                ->setCode($code)
                ->setBudget($budget);
            $manager->persist($dept);
            $departements[$code] = $dept;
        }

        return $departements;
    }

    /** @return Poste[] */
    private function loadPostes(ObjectManager $manager): array
    {
        $data = [
            ['Développeur Senior',   3, 400_000.0,   700_000.0],
            ['Chef de Projet',       4, 600_000.0,   900_000.0],
            ['Comptable',            2, 300_000.0,   500_000.0],
            ['Chargé RH',            2, 280_000.0,   450_000.0],
            ['Directeur Technique',  5, 900_000.0, 1_500_000.0],
            ['Commercial Junior',    1, 200_000.0,   350_000.0],
            ['Analyste Financier',   3, 380_000.0,   620_000.0],
        ];

        $postes = [];
        foreach ($data as [$intitule, $niveau, $min, $max]) {
            $poste = (new Poste())
                ->setIntitule($intitule)
                ->setNiveauHierarchique($niveau)
                ->setSalaireMin($min)
                ->setSalaireMax($max);
            $manager->persist($poste);
            $postes[$intitule] = $poste;
        }

        return $postes;
    }

    /**
     * @param Departement[] $departements
     * @param Poste[]       $postes
     */
    private function loadEmployes(ObjectManager $manager, array $departements, array $postes): void
    {
        // [matricule, nom, prenom, email, dateNaissance, genre, deptKey, posteKey, salaire, typeContrat]
        $data = [
            ['EMP001', 'Diallo',  'Moussa',   'moussa.diallo@sentech.sn',   '1988-03-15', 'M', 'INFO', 'Développeur Senior',  580_000.0, TypeContratEnum::CDI],
            ['EMP002', 'Ndiaye',  'Fatou',    'fatou.ndiaye@sentech.sn',    '1990-07-22', 'F', 'RH',   'Chargé RH',           350_000.0, TypeContratEnum::CDI],
            ['EMP003', 'Sow',     'Ibrahima', 'ibrahima.sow@sentech.sn',    '1985-11-08', 'M', 'FIN',  'Comptable',           420_000.0, TypeContratEnum::CDI],
            ['EMP004', 'Fall',    'Aminata',  'aminata.fall@sentech.sn',    '1992-04-30', 'F', 'INFO', 'Chef de Projet',      750_000.0, TypeContratEnum::CDI],
            ['EMP005', 'Diop',    'Omar',     'omar.diop@sentech.sn',       '1980-09-12', 'M', 'INFO', 'Directeur Technique', 1_200_000.0, TypeContratEnum::CDI],
            ['EMP006', 'Sy',      'Mariama',  'mariama.sy@sentech.sn',      '1993-01-25', 'F', 'FIN',  'Comptable',           380_000.0, TypeContratEnum::CDI],
            ['EMP007', 'Ba',      'Cheikh',   'cheikh.ba@sentech.sn',       '1987-06-18', 'M', 'INFO', 'Développeur Senior',  620_000.0, TypeContratEnum::CDI],
            ['EMP008', 'Diagne',  'Rokhaya',  'rokhaya.diagne@sentech.sn',  '1995-08-05', 'F', 'RH',   'Chargé RH',           300_000.0, TypeContratEnum::CDD],
            ['EMP009', 'Niang',   'Aliou',    'aliou.niang@sentech.sn',     '1991-12-20', 'M', 'FIN',  'Analyste Financier',  410_000.0, TypeContratEnum::CDI],
            ['EMP010', 'Sall',    'Yaye',     'yaye.sall@sentech.sn',       '1989-05-14', 'F', 'INFO', 'Développeur Senior',  560_000.0, TypeContratEnum::CDI],
            ['EMP011', 'Camara',  'Lamine',   'lamine.camara@sentech.sn',   '1996-02-28', 'M', 'COM',  'Commercial Junior',   220_000.0, TypeContratEnum::STAGE],
            ['EMP012', 'Badji',   'Coumba',   'coumba.badji@sentech.sn',    '1983-10-10', 'F', 'DIR',  'Chef de Projet',      880_000.0, TypeContratEnum::CDI],
        ];

        foreach ($data as [$matricule, $nom, $prenom, $email, $dateNaissance, $genre, $deptKey, $posteKey, $salaire, $typeContrat]) {
            $employe = (new Employe())
                ->setMatricule($matricule)
                ->setNom($nom)
                ->setPrenom($prenom)
                ->setEmail($email)
                ->setDateNaissance(new \DateTime($dateNaissance))
                ->setGenre($genre)
                ->setDepartement($departements[$deptKey])
                ->setPoste($postes[$posteKey]);

            $manager->persist($employe);

            $dateFin = match ($typeContrat) {
                TypeContratEnum::CDD   => new \DateTime('+2 years'),
                TypeContratEnum::STAGE => new \DateTime('+6 months'),
                default                => null,
            };

            $contrat = (new Contrat())
                ->setTypeContrat($typeContrat)
                ->setDateDebut(new \DateTime('2022-01-01'))
                ->setDateFin($dateFin)
                ->setSalaireBase($salaire)
                ->setPeriodeEssai($typeContrat === TypeContratEnum::CDI)
                ->setEmploye($employe);

            $manager->persist($contrat);

            $evaluation = (new Evaluation())
                ->setPeriode('S1-2025')
                ->setNote((float) random_int(12, 19))
                ->setCommentaire('Bonne performance générale.')
                ->setDateEvaluation(new \DateTime('2025-06-30'))
                ->setEmploye($employe);

            $manager->persist($evaluation);
        }

        // Quelques congés d'exemple
        $congesData = [
            ['EMP001', TypeCongeEnum::ANNUEL,    '2025-07-01', '2025-07-15', StatutCongeEnum::APPROUVE,   'Vacances annuelles'],
            ['EMP002', TypeCongeEnum::MALADIE,   '2025-03-10', '2025-03-17', StatutCongeEnum::APPROUVE,   'Repos médical'],
            ['EMP004', TypeCongeEnum::MATERNITE, '2025-09-01', '2025-12-01', StatutCongeEnum::EN_ATTENTE, null],
            ['EMP007', TypeCongeEnum::SANS_SOLDE,'2025-08-01', '2025-08-10', StatutCongeEnum::REFUSE,     'Raisons personnelles'],
        ];

        $employesByMatricule = [];
        foreach ($data as [$matricule]) {
            $employesByMatricule[$matricule] = null;
        }

        $found = $manager->getRepository(Employe::class)->findAll();
        foreach ($found as $emp) {
            $employesByMatricule[$emp->getMatricule()] = $emp;
        }

        foreach ($congesData as [$matricule, $typeConge, $debut, $fin, $statut, $motif]) {
            $employe = $employesByMatricule[$matricule] ?? null;
            if ($employe === null) {
                continue;
            }
            $conge = (new Conge())
                ->setTypeConge($typeConge)
                ->setDateDebut(new \DateTime($debut))
                ->setDateFin(new \DateTime($fin))
                ->setStatut($statut)
                ->setMotif($motif)
                ->setEmploye($employe);

            $manager->persist($conge);
        }

        $manager->flush();
    }
}

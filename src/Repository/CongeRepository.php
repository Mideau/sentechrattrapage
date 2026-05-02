<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Conge;
use App\Entity\Employe;
use App\Enum\StatutCongeEnum;
use App\Enum\TypeCongeEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Conge>
 */
class CongeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conge::class);
    }

    public function findCongesEnAttenteByEmploye(Employe $employe): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.statut = :statut')
            ->setParameter('employe', $employe)
            ->setParameter('statut', StatutCongeEnum::EN_ATTENTE)
            ->orderBy('c.dateDebut', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getDureeTotaleCongesAnnuelsByEmployeAndYear(Employe $employe, int $annee): int
    {
        $debut = new \DateTime("{$annee}-01-01");
        $fin   = new \DateTime("{$annee}-12-31 23:59:59");

        $conges = $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.typeConge = :type')
            ->andWhere('c.statut IN (:statuts)')
            ->andWhere('c.dateDebut >= :debut AND c.dateDebut <= :fin')
            ->setParameter('employe', $employe)
            ->setParameter('type', TypeCongeEnum::ANNUEL)
            ->setParameter('statuts', [StatutCongeEnum::APPROUVE, StatutCongeEnum::EN_ATTENTE])
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getResult();

        $total = 0;
        foreach ($conges as $conge) {
            $total += (int) $conge->getDateDebut()->diff($conge->getDateFin())->days + 1;
        }

        return $total;
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Contrat;
use App\Entity\Departement;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contrat>
 */
class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

    public function findContratActifByEmploye(Employe $employe): ?Contrat
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.dateFin IS NULL OR c.dateFin >= :today')
            ->setParameter('employe', $employe)
            ->setParameter('today', $today)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findContratsActifsByDepartement(Departement $dept): array
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('c')
            ->innerJoin('c.employe', 'e')
            ->andWhere('e.departement = :dept')
            ->andWhere('c.dateFin IS NULL OR c.dateFin >= :today')
            ->setParameter('dept', $dept)
            ->setParameter('today', $today)
            ->getQuery()
            ->getResult();
    }
}

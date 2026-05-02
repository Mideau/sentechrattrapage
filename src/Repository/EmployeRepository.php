<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Departement;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Employe>
 */
class EmployeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employe::class);
    }

    public function createQueryBuilderAll(): QueryBuilder
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.departement', 'd')->addSelect('d')
            ->leftJoin('e.poste', 'p')->addSelect('p')
            ->orderBy('e.nom', 'ASC');
    }

    public function findByDepartement(Departement $dept): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.departement = :dept')
            ->setParameter('dept', $dept)
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findActifs(): array
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('e')
            ->innerJoin('e.contrats', 'c')
            ->andWhere('c.dateFin IS NULL OR c.dateFin >= :today')
            ->setParameter('today', $today)
            ->distinct()
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

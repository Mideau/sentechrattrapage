<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Employe;
use App\Entity\Evaluation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evaluation>
 */
class EvaluationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evaluation::class);
    }

    public function findByEmployeOrderedByDate(Employe $employe): array
    {
        return $this->createQueryBuilder('ev')
            ->andWhere('ev.employe = :employe')
            ->setParameter('employe', $employe)
            ->orderBy('ev.dateEvaluation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getMoyenneNoteByEmploye(Employe $employe): ?float
    {
        $result = $this->createQueryBuilder('ev')
            ->select('AVG(ev.note) as moyenne')
            ->andWhere('ev.employe = :employe')
            ->setParameter('employe', $employe)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (float) $result : null;
    }

    public function findDerniereEvaluationByEmploye(Employe $employe): ?Evaluation
    {
        return $this->createQueryBuilder('ev')
            ->andWhere('ev.employe = :employe')
            ->setParameter('employe', $employe)
            ->orderBy('ev.dateEvaluation', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;
use App\Repository\ContratRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ContratService implements IContratService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ContratRepository $contratRepository,
    ) {}

    public function getContratActif(Employe $employe): ServiceResult
    {
        try {
            $contrat = $this->contratRepository->findContratActifByEmploye($employe);

            if ($contrat === null) {
                return ServiceResult::failure("Aucun contrat actif trouvé pour cet employé.");
            }

            return ServiceResult::success($contrat);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la récupération du contrat actif : " . $e->getMessage());
        }
    }

    public function cloturerContrat(Contrat $contrat): ServiceResult
    {
        try {
            $contrat->setDateFin(new \DateTime());
            $this->em->flush();

            return ServiceResult::success($contrat);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la clôture du contrat : " . $e->getMessage());
        }
    }

    public function resilierContrat(Contrat $contrat, \DateTime $dateFin): ServiceResult
    {
        try {
            if ($dateFin < $contrat->getDateDebut()) {
                return ServiceResult::failure("La date de résiliation ne peut pas être antérieure à la date de début du contrat.");
            }

            $contrat->setDateFin($dateFin);
            $this->em->flush();

            return ServiceResult::success($contrat);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la résiliation du contrat : " . $e->getMessage());
        }
    }
}

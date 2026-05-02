<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Conge;
use App\Entity\Contrat;
use App\Entity\Departement;
use App\Entity\Employe;
use App\Entity\Evaluation;
use App\Enum\TypeContratEnum;
use App\Enum\TypeCongeEnum;
use App\Model\ServiceResult;
use App\Repository\CongeRepository;
use App\Repository\ContratRepository;
use Doctrine\ORM\EntityManagerInterface;

final class EmployeService implements IEmployeService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ContratRepository $contratRepository,
        private readonly CongeRepository $congeRepository,
    ) {}

    public function modifierEmploye(Employe $employe): ServiceResult
    {
        try {
            $this->em->flush();

            return ServiceResult::success($employe);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la modification de l'employé : " . $e->getMessage());
        }
    }

    public function creerEmploye(Employe $employe): ServiceResult
    {
        try {
            $age = (new \DateTime())->diff($employe->getDateNaissance())->y;

            if ($age < 18) {
                return ServiceResult::failure("L'employé doit avoir au moins 18 ans à la date d'embauche.");
            }

            $this->em->persist($employe);
            $this->em->flush();

            return ServiceResult::success($employe);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la création de l'employé : " . $e->getMessage());
        }
    }

    public function ajouterContrat(Employe $employe, Contrat $contrat): ServiceResult
    {
        try {
            // deja un contrat actif -> on stop
            $contratActif = $this->contratRepository->findContratActifByEmploye($employe);
            if ($contratActif !== null) {
                return ServiceResult::failure("L'employé possède déjà un contrat actif.");
            }

            // fourchete salariale du poste
            $poste = $employe->getPoste();
            if ($poste !== null) {
                if ($contrat->getSalaireBase() < $poste->getSalaireMin()
                    || $contrat->getSalaireBase() > $poste->getSalaireMax()
                ) {
                    return ServiceResult::failure(
                        sprintf(
                            "Le salaire est hors de la fourchette autorisée pour ce poste (min: %s — max: %s).",
                            number_format($poste->getSalaireMin(), 0, ',', ' '),
                            number_format($poste->getSalaireMax(), 0, ',', ' ')
                        )
                    );
                }
            }

            // budget dept, faut pas que ca depasse
            $dept = $employe->getDepartement();
            if ($dept !== null) {
                $budgetResult = $this->verifierBudgetDepartement($dept, $contrat->getSalaireBase());
                if (!$budgetResult->success) {
                    return $budgetResult;
                }
            }

            $contrat->setEmploye($employe);
            $this->em->persist($contrat);
            $this->em->flush();

            return ServiceResult::success($contrat);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de l'ajout du contrat : " . $e->getMessage());
        }
    }

    public function ajouterConge(Employe $employe, Conge $conge): ServiceResult
    {
        try {
            if ($conge->getTypeConge() === TypeCongeEnum::ANNUEL) {
                $annee = (int) $conge->getDateDebut()->format('Y');
                $dejaConsommes = $this->congeRepository
                    ->getDureeTotaleCongesAnnuelsByEmployeAndYear($employe, $annee);

                $joursDemandes = (int) $conge->getDateDebut()->diff($conge->getDateFin())->days + 1;

                if ($dejaConsommes + $joursDemandes > 30) {
                    return ServiceResult::failure(
                        sprintf(
                            "Quota de congés annuels dépassé. Déjà consommés : %d j, demandés : %d j (maximum autorisé : 30 j).",
                            $dejaConsommes,
                            $joursDemandes
                        )
                    );
                }
            }

            $conge->setEmploye($employe);
            $this->em->persist($conge);
            $this->em->flush();

            return ServiceResult::success($conge);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de l'ajout du congé : " . $e->getMessage());
        }
    }

    public function ajouterEvaluation(Employe $employe, Evaluation $evaluation): ServiceResult
    {
        try {
            $contratActif = $this->contratRepository->findContratActifByEmploye($employe);

            if ($contratActif === null) {
                return ServiceResult::failure("Impossible d'évaluer un employé sans contrat actif.");
            }

            $moisAnciennete = (int) $contratActif->getDateDebut()->diff(new \DateTime())->m
                + ((int) $contratActif->getDateDebut()->diff(new \DateTime())->y * 12);

            if ($moisAnciennete < 6) {
                return ServiceResult::failure(
                    sprintf(
                        "Le contrat actif doit avoir au moins 6 mois d'ancienneté pour être évalué (ancienneté actuelle : %d mois).",
                        $moisAnciennete
                    )
                );
            }

            $evaluation->setEmploye($employe);
            $this->em->persist($evaluation);
            $this->em->flush();

            return ServiceResult::success($evaluation);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de l'ajout de l'évaluation : " . $e->getMessage());
        }
    }

    public function supprimerEmploye(Employe $employe): ServiceResult
    {
        try {
            $contratActif = $this->contratRepository->findContratActifByEmploye($employe);

            if ($contratActif !== null && $contratActif->getTypeContrat() === TypeContratEnum::CDI) {
                return ServiceResult::failure(
                    "Impossible de supprimer l'employé : il possède un contrat CDI actif. Clôturez d'abord le contrat."
                );
            }

            $congesEnAttente = $this->congeRepository->findCongesEnAttenteByEmploye($employe);

            if (count($congesEnAttente) > 0) {
                return ServiceResult::failure(
                    sprintf(
                        "Impossible de supprimer l'employé : il a %d congé(s) en attente de validation.",
                        count($congesEnAttente)
                    )
                );
            }

            $this->em->remove($employe);
            $this->em->flush();

            return ServiceResult::success();
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la suppression de l'employé : " . $e->getMessage());
        }
    }

    public function verifierBudgetDepartement(Departement $dept, float $nouveauSalaire = 0): ServiceResult
    {
        try {
            $contratsActifs = $this->contratRepository->findContratsActifsByDepartement($dept);

            $masseSalariale = array_sum(
                array_map(fn(Contrat $c) => $c->getSalaireBase(), $contratsActifs)
            );

            $total = $masseSalariale + $nouveauSalaire;

            if ($total > $dept->getBudget()) {
                return ServiceResult::failure(
                    sprintf(
                        "Budget du département '%s' dépassé. Budget disponible : %s — Masse salariale totale projetée : %s.",
                        $dept->getNom(),
                        number_format($dept->getBudget(), 0, ',', ' '),
                        number_format($total, 0, ',', ' ')
                    )
                );
            }

            return ServiceResult::success([
                'budget'          => $dept->getBudget(),
                'masseSalariale'  => $masseSalariale,
                'nouveauSalaire'  => $nouveauSalaire,
                'totalProjecte'   => $total,
                'disponible'      => $dept->getBudget() - $total,
            ]);
        } catch (\Throwable $e) {
            return ServiceResult::failure("Erreur lors de la vérification du budget : " . $e->getMessage());
        }
    }

    public function transfertEmploye(Employe $employe, Departement $nouveauDept, Contrat $nouveauContrat): ServiceResult
    {
        $this->em->beginTransaction();

        try {
            $ancienContrat = $this->contratRepository->findContratActifByEmploye($employe);
            if ($ancienContrat !== null) {
                $ancienContrat->setDateFin(new \DateTime());
            }

            $budgetResult = $this->verifierBudgetDepartement($nouveauDept, $nouveauContrat->getSalaireBase());
            if (!$budgetResult->success) {
                $this->em->rollback();
                return $budgetResult;
            }

            $employe->setDepartement($nouveauDept);

            $nouveauContrat->setEmploye($employe);
            $this->em->persist($nouveauContrat);

            $this->em->flush();
            $this->em->commit();

            return ServiceResult::success($employe);
        } catch (\Throwable $e) {
            $this->em->rollback();

            return ServiceResult::failure(
                "Erreur lors du transfert de l'employé : " . $e->getMessage()
            );
        }
    }
}

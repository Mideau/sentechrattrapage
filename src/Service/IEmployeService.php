<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Conge;
use App\Entity\Contrat;
use App\Entity\Departement;
use App\Entity\Employe;
use App\Entity\Evaluation;
use App\Model\ServiceResult;

interface IEmployeService
{
    public function creerEmploye(Employe $employe): ServiceResult;

    public function ajouterContrat(Employe $employe, Contrat $contrat): ServiceResult;

    public function ajouterConge(Employe $employe, Conge $conge): ServiceResult;

    public function ajouterEvaluation(Employe $employe, Evaluation $evaluation): ServiceResult;

    public function supprimerEmploye(Employe $employe): ServiceResult;

    public function verifierBudgetDepartement(Departement $dept, float $nouveauSalaire): ServiceResult;

    public function transfertEmploye(Employe $employe, Departement $nouveauDept, Contrat $nouveauContrat): ServiceResult;

    public function modifierEmploye(Employe $employe): ServiceResult;
}

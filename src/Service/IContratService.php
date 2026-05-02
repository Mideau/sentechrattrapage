<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;

interface IContratService
{
    public function getContratActif(Employe $employe): ServiceResult;

    public function cloturerContrat(Contrat $contrat): ServiceResult;

    public function resilierContrat(Contrat $contrat, \DateTime $dateFin): ServiceResult;
}

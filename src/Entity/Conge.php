<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\StatutCongeEnum;
use App\Enum\TypeCongeEnum;
use App\Repository\CongeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CongeRepository::class)]
class Conge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TypeCongeEnum::class)]
    #[Assert\NotNull]
    private TypeCongeEnum $typeConge;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank]
    private \DateTime $dateDebut;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank]
    #[Assert\GreaterThan(
        propertyPath: 'dateDebut',
        message: 'La date de fin doit être postérieure à la date de début.'
    )]
    private \DateTime $dateFin;

    #[ORM\Column(enumType: StatutCongeEnum::class)]
    #[Assert\NotNull]
    private StatutCongeEnum $statut = StatutCongeEnum::EN_ATTENTE;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'conges')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employe $employe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeConge(): TypeCongeEnum
    {
        return $this->typeConge;
    }

    public function setTypeConge(TypeCongeEnum $typeConge): static
    {
        $this->typeConge = $typeConge;

        return $this;
    }

    public function getDateDebut(): \DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): \DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getStatut(): StatutCongeEnum
    {
        return $this->statut;
    }

    public function setStatut(StatutCongeEnum $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $motif): static
    {
        $this->motif = $motif;

        return $this;
    }

    public function getEmploye(): ?Employe
    {
        return $this->employe;
    }

    public function setEmploye(?Employe $employe): static
    {
        $this->employe = $employe;

        return $this;
    }
}

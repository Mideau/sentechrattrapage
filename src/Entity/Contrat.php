<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\TypeContratEnum;
use App\Repository\ContratRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ContratRepository::class)]
class Contrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TypeContratEnum::class)]
    #[Assert\NotNull]
    private TypeContratEnum $typeContrat;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotBlank]
    private \DateTime $dateDebut;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTime $dateFin = null;

    #[ORM\Column]
    #[Assert\Positive]
    private float $salaireBase;

    #[ORM\Column]
    private bool $periodeEssai = false;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'contrats')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employe $employe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeContrat(): TypeContratEnum
    {
        return $this->typeContrat;
    }

    public function setTypeContrat(TypeContratEnum $typeContrat): static
    {
        $this->typeContrat = $typeContrat;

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

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getSalaireBase(): float
    {
        return $this->salaireBase;
    }

    public function setSalaireBase(float $salaireBase): static
    {
        $this->salaireBase = $salaireBase;

        return $this;
    }

    public function isPeriodeEssai(): bool
    {
        return $this->periodeEssai;
    }

    public function setPeriodeEssai(bool $periodeEssai): static
    {
        $this->periodeEssai = $periodeEssai;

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

    #[Assert\Callback]
    public function validateDateFin(ExecutionContextInterface $context): void
    {
        if (isset($this->typeContrat) && $this->typeContrat !== TypeContratEnum::CDI && $this->dateFin === null) {
            $context->buildViolation('La date de fin est obligatoire pour les contrats CDD et STAGE.')
                ->atPath('dateFin')
                ->addViolation();
        }
    }
}

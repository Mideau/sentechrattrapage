<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PosteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PosteRepository::class)]
class Poste
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private string $intitule;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 5)]
    private int $niveauHierarchique;

    #[ORM\Column]
    #[Assert\Positive]
    private float $salaireMin;

    #[ORM\Column]
    #[Assert\Positive]
    #[Assert\GreaterThan(
        propertyPath: 'salaireMin',
        message: 'Le salaire maximum doit être supérieur au salaire minimum.'
    )]
    private float $salaireMax;

    #[ORM\OneToMany(targetEntity: Employe::class, mappedBy: 'poste', cascade: ['persist'])]
    private Collection $employes;

    public function __construct()
    {
        $this->employes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIntitule(): string
    {
        return $this->intitule;
    }

    public function setIntitule(string $intitule): static
    {
        $this->intitule = $intitule;

        return $this;
    }

    public function getNiveauHierarchique(): int
    {
        return $this->niveauHierarchique;
    }

    public function setNiveauHierarchique(int $niveauHierarchique): static
    {
        $this->niveauHierarchique = $niveauHierarchique;

        return $this;
    }

    public function getSalaireMin(): float
    {
        return $this->salaireMin;
    }

    public function setSalaireMin(float $salaireMin): static
    {
        $this->salaireMin = $salaireMin;

        return $this;
    }

    public function getSalaireMax(): float
    {
        return $this->salaireMax;
    }

    public function setSalaireMax(float $salaireMax): static
    {
        $this->salaireMax = $salaireMax;

        return $this;
    }

    public function getEmployes(): Collection
    {
        return $this->employes;
    }

    public function addEmploye(Employe $employe): static
    {
        if (!$this->employes->contains($employe)) {
            $this->employes->add($employe);
            $employe->setPoste($this);
        }

        return $this;
    }

    public function removeEmploye(Employe $employe): static
    {
        $this->employes->removeElement($employe);

        return $this;
    }
}

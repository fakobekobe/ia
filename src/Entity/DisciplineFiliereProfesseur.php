<?php

namespace App\Entity;

use App\Repository\DisciplineFiliereProfesseurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DisciplineFiliereProfesseurRepository::class)]
#[UniqueEntity(fields: ['disciplineFiliere', 'professeur'], errorPath: 'professeur', message: "Ce professeur est déjà associé à la discipline de cette filière.")]
class DisciplineFiliereProfesseur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?DisciplineFiliere $disciplineFiliere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professeur $professeur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDisciplineFiliere(): ?DisciplineFiliere
    {
        return $this->disciplineFiliere;
    }

    public function setDisciplineFiliere(?DisciplineFiliere $disciplineFiliere): static
    {
        $this->disciplineFiliere = $disciplineFiliere;

        return $this;
    }

    public function getProfesseur(): ?Professeur
    {
        return $this->professeur;
    }

    public function setProfesseur(?Professeur $professeur): static
    {
        $this->professeur = $professeur;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\CoursClasseRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: CoursClasseRepository::class)]
#[UniqueEntity(field: ['cours', 'classe'], errorPath:'cours', message:'Ce cours est déjà affecté à cette classe.')]
class CoursClasse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cours $cours = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Classe $classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?DisciplineFiliere $disciplineFiliere = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCours(): ?Cours
    {
        return $this->cours;
    }

    public function setCours(?Cours $cours): static
    {
        $this->cours = $cours;

        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;

        return $this;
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
}

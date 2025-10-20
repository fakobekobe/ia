<?php

namespace App\Entity;

use App\Repository\DisciplineFiliereRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DisciplineFiliereRepository::class)]
#[UniqueEntity(fields: ['filiere', 'discipline'], errorPath: 'discipline', message: "Cette discipline appartient déjà à cette filière.")]
class DisciplineFiliere
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?FiliereAnneeCourante $filiere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Discipline $discipline = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFiliere(): ?FiliereAnneeCourante
    {
        return $this->filiere;
    }

    public function setFiliere(?FiliereAnneeCourante $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getDiscipline(): ?Discipline
    {
        return $this->discipline;
    }

    public function setDiscipline(?Discipline $discipline): static
    {
        $this->discipline = $discipline;

        return $this;
    }
}

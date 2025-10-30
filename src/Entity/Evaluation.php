<?php

namespace App\Entity;

use App\Repository\EvaluationRepository;
use Doctrine\ORM\Mapping as ORM;
use \DateTime;

#[ORM\Entity(repositoryClass: EvaluationRepository::class)]
class Evaluation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?PeriodeAcademique $periodeacademique = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?DisciplineFiliere $disciplinefiliere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Classe $classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeEvaluation $typeevaluation = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?AnneeAcademique $anneeacademqiue = null;

    #[ORM\Column]
    private ?DateTime $date = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column]
    private ?int $bareme = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPeriodeacademique(): ?PeriodeAcademique
    {
        return $this->periodeacademique;
    }

    public function setPeriodeacademique(?PeriodeAcademique $periodeacademique): static
    {
        $this->periodeacademique = $periodeacademique;

        return $this;
    }

    public function getDisciplinefiliere(): ?DisciplineFiliere
    {
        return $this->disciplinefiliere;
    }

    public function setDisciplinefiliere(?DisciplineFiliere $disciplinefiliere): static
    {
        $this->disciplinefiliere = $disciplinefiliere;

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

    public function getTypeevaluation(): ?TypeEvaluation
    {
        return $this->typeevaluation;
    }

    public function setTypeevaluation(?TypeEvaluation $typeevaluation): static
    {
        $this->typeevaluation = $typeevaluation;

        return $this;
    }

    public function getAnneeacademqiue(): ?AnneeAcademique
    {
        return $this->anneeacademqiue;
    }

    public function setAnneeacademqiue(?AnneeAcademique $anneeacademqiue): static
    {
        $this->anneeacademqiue = $anneeacademqiue;

        return $this;
    }

    public function getDate(): ?DateTime
    {
        return $this->date;
    }

    public function setDate(?DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(?int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getBareme(): ?int
    {
        return $this->bareme;
    }

    public function setBareme(?int $bareme): static
    {
        $this->bareme = $bareme;

        return $this;
    }
}

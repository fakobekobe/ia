<?php

namespace App\Entity;

use App\Repository\EvaluationRepository;
use Doctrine\ORM\Mapping as ORM;
use \DateTime;
use Symfony\Component\Validator\Constraints as Assert;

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
    private ?AnneeAcademique $anneeacademique = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?DateTime $date = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?DateTime $dateFin = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Positive()]
    private ?int $duree = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Positive()]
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

    public function getAnneeacademique(): ?AnneeAcademique
    {
        return $this->anneeacademique;
    }

    public function setAnneeacademique(?AnneeAcademique $anneeacademique): static
    {
        $this->anneeacademique = $anneeacademique;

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

    public function getDateAffichage(): string
    {
        return $this->date->format(format: 'd/m/Y') ?? '';
    }

    public function getDateHTML(): string
    {
        return $this->date->format(format: "Y-m-d\\TH:i") ?? '';
    }

    public function getDateFin(): ?DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(?DateTime $date): static
    {
        $this->dateFin = $date;

        return $this;
    }

    public function getDateFinAffichage(): string
    {
        return $this->dateFin->format(format: 'd/m/Y') ?? '';
    }

    public function getDateFinHTML(): string
    {
        return $this->dateFin->format(format: "Y-m-d\\TH:i") ?? '';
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

    public function getDescription(): string
    {
        return 'Du ' . $this->getDateAffichage() . ' au ' . $this->getDateFinAffichage() . ' - Durée : ' . $this->getDuree() . ' minutes - Barème : /' . $this->getBareme();
    }
}

<?php

namespace App\Entity;

use App\Repository\QuestionnaireRepository;
use Doctrine\ORM\Mapping as ORM;
use \DateTime;

#[ORM\Entity(repositoryClass: QuestionnaireRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Questionnaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professeur $professeur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Filiere $filiere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeQuestionnaire $typequestionnaire = null;

    #[ORM\Column]
    private ?DateTime $date = null;

    #[ORM\Column(length: 500)]
    private ?string $question = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getFiliere(): ?Filiere
    {
        return $this->filiere;
    }

    public function setFiliere(?Filiere $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getTypequestionnaire(): ?TypeQuestionnaire
    {
        return $this->typequestionnaire;
    }

    public function setTypequestionnaire(?TypeQuestionnaire $typequestionnaire): static
    {
        $this->typequestionnaire = $typequestionnaire;

        return $this;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(?string $question): static
    {
        $this->question = $question;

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

    /**
     * Cette méthode doit être public pour fonctionner
     * Elle est appelée avant chaque enregistrement
     */
    #[ORM\PrePersist]
    public function automatisationDesDates() : void
    {
        if($this->getDate() === null)
        {
            $this->setDate(date: new DateTime());
        }
    }
    
}

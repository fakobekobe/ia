<?php

namespace App\Entity;

use App\Repository\ConfigurationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ConfigurationRepository::class)]
class Configuration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $denomination = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $sigle = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contact = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(nullable: true)]
    private ?int $anneeCourante = null;

    #[ORM\Column(nullable: true)]
    private ?int $typeQuestionnaireQCM = null;

    #[ORM\Column(nullable: true)]
    private ?int $typeQuestionnaireTEXTE = null;

    #[ORM\Column(nullable: true)]
    private ?int $typeQuestionnaireFICHIER = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDenomination(): ?string
    {
        return $this->denomination;
    }

    public function setDenomination(?string $denomination): static
    {
        $this->denomination = $denomination;

        return $this;
    }

    public function getSigle(): ?string
    {
        return $this->sigle;
    }

    public function setSigle(?string $sigle): static
    {
        $this->sigle = $sigle;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(?string $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getAnneeCourante(): ?int
    {
        return $this->anneeCourante;
    }

    public function setAnneeCourante(?int $anneeCourante): static
    {
        $this->anneeCourante = $anneeCourante;

        return $this;
    }

    public function getTypeQuestionnaireQCM(): ?int
    {
        return $this->typeQuestionnaireQCM;
    }

    public function setTypeQuestionnaireQCM(?int $typeQuestionnaireQCM): static
    {
        $this->typeQuestionnaireQCM = $typeQuestionnaireQCM;

        return $this;
    }

    public function getTypeQuestionnaireTEXTE(): ?int
    {
        return $this->typeQuestionnaireTEXTE;
    }

    public function setTypeQuestionnaireTEXTE(?int $typeQuestionnaireTEXTE): static
    {
        $this->typeQuestionnaireTEXTE = $typeQuestionnaireTEXTE;

        return $this;
    }

    public function getTypeQuestionnaireFICHIER(): ?int
    {
        return $this->typeQuestionnaireFICHIER;
    }

    public function setTypeQuestionnaireFICHIER(?int $typeQuestionnaireFICHIER): static
    {
        $this->typeQuestionnaireFICHIER = $typeQuestionnaireFICHIER;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\CoursRepository;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\Mapping as ORM;
use \DateTime;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CoursRepository::class)]
#[UniqueEntity(fields: 'fichier')]
#[ORM\HasLifecycleCallbacks]
class Cours
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $titre = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank]
    private ?string $fichier = null;

    #[ORM\Column]
    private ?DateTime $datePublication = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Professeur $professeur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getFichier(): ?string
    {
        return $this->fichier;
    }

    public function setFichier(?string $fichier): static
    {
        $this->fichier = $fichier;

        return $this;
    }

    public function getDatePublication(): ?DateTime
    {
        return $this->datePublication;
    }

    public function setDatePublication(?DateTime $datePublication): static
    {
        $this->datePublication = $datePublication;

        return $this;
    }

    public function getDateHTML() : string
    {
        return $this->getDatePublication()->format(format: 'd/m/Y à H:i');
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

    public function getPathFichier() : string
    {
        return Utilitaire::getPathImage() . DIRECTORY_SEPARATOR . $this->getFichier();
    }

    /**
     * Cette méthode doit être public pour fonctionner
     * Elle est appelée avant chaque enregistrement
     */
    #[ORM\PrePersist]
    public function automatisationDesDates() : void
    {
        if($this->getDatePublication() === null)
        {
            $this->setDatePublication(datePublication: new DateTime());
        }
    }
}

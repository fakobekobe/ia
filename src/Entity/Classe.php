<?php

namespace App\Entity;

use App\Repository\ClasseRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: ClasseRepository::class)]
#[UniqueEntity(fields: ['filiere', 'ordre'], errorPath: 'ordre', message: "Cette classe existe déjà.")]
class Classe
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
    private ?Ordre $ordre = null;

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

    public function getOrdre(): ?Ordre
    {
        return $this->ordre;
    }

    public function setOrdre(?Ordre $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getDescription() : string
    {
        return $this->getFiliere()->getFiliere()->getCycle()->getLibelle() . ' en ' .
                $this->getFiliere()->getFiliere()->getNiveau()->getLibelle() . ' option ' .
                $this->getFiliere()->getFiliere()->getOptions()->getLibelle() . ' ' .
                $this->getFiliere()->getAnneecourante()->getLibelle() . ' ' .
                $this->getOrdre()->getLibelle() ;
    }
}

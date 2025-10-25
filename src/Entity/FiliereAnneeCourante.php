<?php

namespace App\Entity;

use App\Repository\FiliereAnneeCouranteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: FiliereAnneeCouranteRepository::class)]
#[UniqueEntity(fields: ['filiere', 'anneecourante'], errorPath: 'anneecourante', message: 'Cette année courante appartient déjà à cette filière')]
class FiliereAnneeCourante
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Filiere $filiere = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?AnneeCourante $anneecourante = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAnneecourante(): ?AnneeCourante
    {
        return $this->anneecourante;
    }

    public function setAnneecourante(?AnneeCourante $anneecourante): static
    {
        $this->anneecourante = $anneecourante;

        return $this;
    }

    public function getDescription() : string
    {
        return $this->getFiliere()->getCycle()->getLibelle() . ' en ' .
                $this->getFiliere()->getNiveau()->getLibelle() . ' option ' .
                $this->getFiliere()->getOptions()->getLibelle() . ' ' .
                $this->getAnneecourante()->getLibelle() ;
    }
}

<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class TraitementFiliereAnneeCourante extends TraitementAbstrait
{
    public function __construct(
        protected ?EntityManagerInterface $em = null,
        protected ?FormInterface $form = null,
        protected ?ServiceEntityRepository $repository = null
        
        )
    {
        parent::__construct(em: $this->em, form: $this->form, repository: $this->repository);
    }

    protected function getObjet(mixed ...$donnees): array
    {
        $objet['id'] = ($donnees[0])->getId();
        $objet['filiere'] = ($donnees[0])->getFiliere()->getId();
        $objet['anneecourante'] = ($donnees[0])->getAnneeCourante()->getId();
        return $objet;
    }

    protected function chaine_data(mixed ...$donnees): string
    {        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets

        foreach($donnees[0] as $data)
        {
            $cycle = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getCycle()->getLibelle()));
            $niveau = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getNiveau()->getLibelle()));
            $option = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getOptions()->getLibelle()));
            $filiere = $cycle . ' en ' . $niveau . ' option ' . $option;
            $anneecourante = ucfirst(string: htmlspecialchars(string: $data->getAnneeCourante()->getLibelle()));
            
            $nom = $filiere . ' ' . $anneecourante;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $filiere . $separateur . 
            $anneecourante . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }
}
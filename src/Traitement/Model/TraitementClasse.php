<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class TraitementClasse extends TraitementAbstrait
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
        $objet['ordre'] = ($donnees[0])->getOrdre()->getId();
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
            $cycle = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getFiliere()->getCycle()->getLibelle()));
            $niveau = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getFiliere()->getNiveau()->getLibelle()));
            $option = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getFiliere()->getOptions()->getLibelle()));
            $anneecourante = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getAnneeCourante()->getLibelle()));
            $filiere = $cycle . ' en ' . $niveau . ' option ' . $option . ' ' . $anneecourante;
            $ordre = htmlspecialchars(string: $data->getOrdre()->getLibelle());

            $nom = $filiere . ' ' . $ordre;
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $filiere . $separateur . 
            $ordre . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }
}
<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class TraitementFiliere extends TraitementAbstrait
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
        $objet['cycle'] = ($donnees[0])->getCycle()->getId();
        $objet['niveau'] = ($donnees[0])->getNiveau()->getId();
        $objet['options'] = ($donnees[0])->getOptions()->getId();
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
            $cycle = ucfirst(string: htmlspecialchars(string: $data->getCycle()->getLibelle()));
            $niveau = ucfirst(string: htmlspecialchars(string: $data->getNiveau()->getLibelle()));
            $options = ucfirst(string: htmlspecialchars(string: $data->getOptions()->getLibelle()));
            $nom = $cycle . ' ' . $niveau . ' ' . $options;
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $cycle . $separateur . 
            $niveau . $separateur . 
            $options . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }
}
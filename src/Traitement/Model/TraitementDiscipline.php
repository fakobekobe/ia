<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class TraitementDiscipline extends TraitementAbstrait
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
        $objet['nom'] = ($donnees[0])->getNom();
        $objet['abreviation'] = ($donnees[0])->getAbreviation();
        return $objet;
    }

    protected function chaine_data(mixed ...$donnees): string
    {
        $propriete = "get" . ucfirst(string: $donnees[1]); // $donnees[1] contient le nom de la propriété
        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets

        foreach($donnees[0] as $data)
        {
            $nom = ucfirst(string: htmlspecialchars(string: $data->getNom()));
            $abreviation = strtoupper(string: htmlspecialchars(string: $data->getAbreviation()));
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $nom . $separateur . 
            $abreviation . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }
}
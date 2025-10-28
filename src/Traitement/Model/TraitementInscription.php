<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class TraitementInscription extends TraitementAbstrait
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
        return [];
    }

    protected function chaine_data(mixed ...$donnees): string
    {        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets

        foreach($donnees[0] as $data)
        {
            $matricule = strtoupper(string: htmlspecialchars(string: $data->getEleve()->getMatricule()));
            $nomComplet = strtoupper(string: htmlspecialchars(string: $data->getEleve()->getNomComplet()));
            $classe = ucfirst(string: htmlspecialchars(string: $data->getClasse()->getDescription()));
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $matricule . $separateur . 
            $nomComplet . $separateur . 
            $classe . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nomComplet) . $v;
        }

        return $tab;
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}
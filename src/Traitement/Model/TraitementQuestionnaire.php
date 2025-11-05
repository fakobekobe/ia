<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementQuestionnaire extends TraitementAbstrait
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
        $objet['professeur'] = ($donnees[0])->getProfesseur()->getId();

        $id_filiere = ($donnees[0])->getFiliere()->getId();
        $liste = $this->repository->getListeFilieres(id_professeur: $objet['professeur']);
        $objet['filiere'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Filiere', index: $id_filiere) : "<option value=\"\">--- Filière ---</option>";

        $objet['typequestionnaire'] = ($donnees[0])->getTypequestionnaire()->getId();
        $objet['question'] = ($donnees[0])->getQuestion();
        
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
            $professeur = ucfirst(string: htmlspecialchars(string: $data->getProfesseur()->getNomComplet()));
            $filiere = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getDescription()));
            $type = htmlspecialchars(string: $data->getTypequestionnaire()->getType());
            $question = nl2br(string: htmlspecialchars(string: $data->getQuestion()));
            $date = $data->getDateAffichage();
            
            $nom = $professeur . ' => ' . $filiere . ' => ' . $type;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $data->getId() . $separateur . 
            $professeur . $separateur . 
            $filiere . $separateur . 
            $type . $separateur . 
            $question . $separateur .            
            $date . $separateur .            
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $data = $this->form->getData();
        $data->setFiliere($donnees['donnees'][1]);
        $this->em->persist(object: $data);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white text-secondary addBtn h1" title="Ajouter une proposition" data-id="$id"><i class="typcn typcn-plus"></i></a>
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}
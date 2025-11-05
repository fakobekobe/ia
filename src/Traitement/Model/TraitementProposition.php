<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementProposition extends TraitementAbstrait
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
        $objet['contenu'] = ($donnees[0])->getContenu();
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
            $questionnaire = $data->getQuestionnaire()->getId();
            $contenu = ucfirst(string: htmlspecialchars(string: $data->getContenu()));
            $nom = $questionnaire . ' => ' . $contenu;
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $data->getId() . $separateur . 
            $questionnaire . $separateur . 
            $contenu . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    public function actionAjouter(mixed ...$donnees) : JsonResponse
    {
        if(count(Utilitaire::getErreur(form: $this->form) ) <= 1)
        {
            return $this->actionAjouterSucces(donnees: $donnees);
        }else{
            return $this->actionAjouterEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $objet = $this->form->getData();
        $questionnaire = $this->repository->findQuestionnaireById($donnees['donnees'][0]);
        $objet->setQuestionnaire($questionnaire);
        $this->em->persist(object: $objet);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    public function actionModifier(mixed ...$donnees) : JsonResponse
    {        
        if($this->form->isSubmitted()) 
        {    
            $data = $this->form->getData();   

            if($data->getContenu())
            {
                return $this->actionModifierSucces(objet: $donnees);                               

            }  else{
                return $this->actionModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
            }    
        }else{
            return $this->actionModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouter_propositionBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white text-secondary addCorrectionBtn h1" title="Ajouter une correction" data-id="$id"><i class="typcn typcn-plus"></i></a>
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}
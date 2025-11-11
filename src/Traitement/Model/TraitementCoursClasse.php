<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementCoursClasse extends TraitementAbstrait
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
        $objet['cours'] = ($donnees[0])->getCours()->getId();
        $objet['classe'] = ($donnees[0])->getClasse()->getId();
        $liste = $this->repository->getListeDisciplines(($donnees[0])->getCours()->getProfesseur()->getId(), $objet['classe']);
        $objet['discipline'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Discipline', index: ($donnees[0])->getDisciplineFiliere()->getId()) : "<option value=\"\">--- Discipline ---</option>";
       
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
            $cours = ucfirst(string: htmlspecialchars(string: $data->getCours()->getTitre()));
            $classe = ucfirst(string: htmlspecialchars(string: $data->getClasse()->getDescription()));
            $discipline = ucfirst(string: htmlspecialchars(string: $data->getDisciplineFiliere()->getDiscipline()->getNom()));

            $nom = $cours . ' => ' . $classe . ' => ' . $discipline;
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $cours . $separateur . 
            $classe . $separateur . 
            $discipline . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    public function actionAjouter(mixed ...$donnees) : JsonResponse
    {
        if($donnees[0])
        {
            return $this->actionAjouterSucces(donnees: $donnees);
        }else{
            return new JsonResponse(data: [
                'code' => self::EXCEPTION, 
                'exception' => 'Veuillez renseigner tous les champs.'
            ]);
        }
    }

    public function actionModifier(mixed ...$donnees) : JsonResponse
    {        
        if($donnees[0])
        {
            return $this->actionModifierSucces(objet: $donnees);
        }else{
            return new JsonResponse(data: [
                'code' => self::EXCEPTION, 
                'exception' => 'Veuillez renseigner tous les champs.'
            ]);
        }
    }

    public function actionModifierSucces(mixed $objet = null): JsonResponse
    {
        $this->em->flush();
        return new JsonResponse(data: ['code' => self::SUCCES]);
    }

    public function actionLister(mixed ...$donnees) : JsonResponse
    {
        if(count(value: $donnees[0]) > 0)
        {
            return $this->actionListerSucces($donnees[0]);
        }else{
            return $this->actionListerEchec();
        }
    }

    protected function actionListerSucces(mixed ...$donnees) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'html' => $this->chaine_data($donnees[0], null)
        ]);
    }

}
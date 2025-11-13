<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementQuestionEvaluation extends TraitementAbstrait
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
        $objet['cycle'] = ($donnees[0])->getEvaluation()->getPeriodeacademique()->getCycle()->getId();
        $liste = $this->repository->getListePeriodes(id_cycle: $objet['cycle']);
        $objet['periode'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Periode', index: ($donnees[0])->getEvaluation()->getPeriodeacademique()->getId()) : "<option value=\"\">--- Période ---</option>";
        $liste = $this->repository->getListeFilieres(id_cycle: $objet['cycle']);

        $id_filiere = ($donnees[0])->getEvaluation()->getDisciplinefiliere()->getFiliere()->getId();
        $objet['filiere'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Filiere', index: $id_filiere) : "<option value=\"\">--- Filière ---</option>";

        $liste = $this->repository->getListeDisciplines(id_filiere: $id_filiere);
        $objet['discipline'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Discipline', index: ($donnees[0])->getEvaluation()->getDisciplinefiliere()->getId()) : "<option value=\"\">--- Discipline ---</option>";
        
        $liste = $this->repository->getListeClasses(id_filiere: $id_filiere);
        $objet['classe'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Classe', index: ($donnees[0])->getEvaluation()->getClasse()->getId()) : "<option value=\"\">--- Classe ---</option>";
        
        $objet['typeevaluation'] = ($donnees[0])->getEvaluation()->getTypeevaluation()->getId();
        
        $liste = $this->repository->getListeEvaluations([
            $objet['typeevaluation'], 
            ($donnees[0])->getEvaluation()->getDisciplinefiliere()->getId(), 
            ($donnees[0])->getEvaluation()->getPeriodeacademique()->getId(),
            ($donnees[0])->getEvaluation()->getClasse()->getId()
        ]);
        $objet['evaluation'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Evaluation', index: ($donnees[0])->getEvaluation()->getId()) : "<option value=\"\">--- Evaluation ---</option>";
        
        $liste = $this->repository->getListeQuestionnaires(($donnees[0])->getEvaluation()->getDisciplinefiliere()->getId());
        $objet['questionnaire'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Question', index: ($donnees[0])->getQuestionnaire()->getId()) : "<option value=\"\">--- Question ---</option>";
        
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
            $cycle = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getPeriodeacademique()->getCycle()->getLibelle()));
            $periode = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getPeriodeacademique()->getPeriode()->getLibelle()));
            $filiere = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getDisciplinefiliere()->getFiliere()->getDescription()));
            $classe = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getClasse()->getDescription()));
            $discipline = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getDisciplinefiliere()->getDiscipline()->getNom()));
            $type = ucfirst(string: htmlspecialchars(string: $data->getEvaluation()->getTypeevaluation()->getType()));
            $evaluation = $data->getEvaluation()->getDescription();
            $question = $data->getQuestionnaire()->getQuestion();
            $ordre = $data->getOrdre()->getLibelle();
            
            $nom = $evaluation . ' => ' . $question . ' => ' . $ordre;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $cycle . $separateur . 
            $periode . $separateur . 
            $filiere . $separateur . 
            $classe . $separateur .
            $discipline . $separateur .
            $type . $separateur .
            $evaluation . $separateur .
            $question . $separateur .
            $ordre . $separateur .
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $data = $this->form->getData();
        $evaluation = $this->repository->findEvaluation($donnees['donnees'][1]['evaluation']);
        $questionnaire = $this->repository->findQuestionnaire($donnees['donnees'][1]['questionnaire']);
        $ordre = $this->repository->findOrdre($donnees['donnees'][1]['ordre']);

        if($this->repository->existeEvaluationQuestionnaire($donnees['donnees'][1]['evaluation'], $donnees['donnees'][1]['questionnaire'])){
            return new JsonResponse(data: ['code' => self::EXCEPTION, 'exception' => "Cette question existe déjà dans cette évaluation."]);
        }

        if($this->repository->existeEvaluationOrdre($donnees['donnees'][1]['evaluation'], $donnees['donnees'][1]['ordre'])){
            return new JsonResponse(data: ['code' => self::EXCEPTION, 'exception' => "Cet ordre existe déjà dans cette évaluation."]);
        }

        $data->setEvaluation($evaluation);
        $data->setQuestionnaire($questionnaire);
        $data->setOrdre($ordre);
        $this->em->persist(object: $data);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    public function actionModifier(mixed ...$donnees) : JsonResponse
    {        
        if($donnees[0]) 
        {                      
            return $this->actionModifierSucces(objet: $donnees);   
        }else{
            return $this->actionModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    public function actionModifierSucces(mixed $objet = null): JsonResponse
    {
        $data = $objet[1];
        $liste_id = [];

        // Vérification avant édition
        $id_QE = $this->repository->existeQuestionEvaluation(
            $objet[2]['evaluation'],
            $objet[2]['questionnaire'],
            $objet[2]['ordre']
        );

        $id_EQ = $this->repository->existeEvaluationQuestionnaire(
            $objet[2]['evaluation'],
            $objet[2]['questionnaire']
        );

        $id_EO = $this->repository->existeEvaluationOrdre(
            $objet[2]['evaluation'],
            $objet[2]['ordre']
        );

        // algo permettant de valider une modification
        $liste_id[] = $id_QE;
        $liste_id[] = $id_EQ;
        $liste_id[] = $id_EO;
        $cpt = 0;
        $i = 0;
        foreach($liste_id as $id)
        {
            if($id)
            {
                if($id == $data->getId())
                {
                    $i++;
                }
                $cpt++;
            }
        }
        //--------------------------------------
        
        if(!$cpt or $cpt == $i)
        {
            $evaluation = $this->repository->findEvaluation($objet[2]['evaluation']);
            $questionnaire = $this->repository->findQuestionnaire($objet[2]['questionnaire']);
            $ordre = $this->repository->findOrdre($objet[2]['ordre']);

            $data->setEvaluation($evaluation);
            $data->setQuestionnaire($questionnaire);
            $data->setOrdre($ordre);
            
            $this->em->flush();
            return new JsonResponse(data: ['code' => self::SUCCES]);
        }else{
            return new JsonResponse(data: ['code' => self::EXCEPTION, 'exception' => "Ce questionnaire d'évaluation existe déjà"]);
        }        
    }
}
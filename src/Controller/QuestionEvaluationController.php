<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\QuestionEvaluationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\QuestionEvaluationType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route(path:'/question-evaluation')]

final class QuestionEvaluationController extends AbstractController
{
    private const PREFIX_NAME = 'app_question_evaluation';
    private const TYPEFORM = QuestionEvaluationType::class;
    private TraitementControlleur $controlleur;
    private QuestionEvaluationRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new QuestionEvaluationRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter_questionnaire_evaluation(
            request: $request, 
            repository: $this->repository, 
            em: $this->em, 
            typeForm: self::TYPEFORM,
            donnees: ['form_type'],
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(view: 'question_evaluation/index.html.twig', parameters: [
            'form' => $contenu['form']->createView(),
            ]);
        }
        
    }

    #[Route(path:'/liste', name: self::PREFIX_NAME . "_liste", methods:["GET"])]
    public function liste(): Response
    {        
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controlleur->liste($this->repository, null);
    }

    #[Route(path: '/check/{id}', name: self::PREFIX_NAME . '_check', methods: ["POST"] , requirements: ['id' => '[0-9]+'])]
    public function check(int $id) : Response
    {
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controlleur->check(objetRepo: $this->repository, id: $id);
    }

    #[Route(path:'/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function modifier(Request $request, int $id) : Response
    {
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        // Gestion du cas du champ select ----------------------
        return $this->controlleur->modifier_questionnaire_evaluation(
            objetRepo: $this->repository, 
            em: $this->em,  
            request: $request, 
            id: $id,
            formType: self::TYPEFORM,
            nomFormulaire : "form_type",
        );       
    }

    #[Route(path:'/supprimer/{id}', name: self::PREFIX_NAME . "_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function supprimer(int $id): Response
    {
        /**
         * Cette méthode du controller permet la suppression d'un objet
         */
        return $this->controlleur->supprimer(
            objetRepo: $this->repository, 
            em: $this->em,  
            id: $id,
        );
    }

    #[Route(path:'/composition/{id}', name: self::PREFIX_NAME . "_composition", methods: ["GET","POST"], requirements: ['id' => '[0-9]+'])]
    public function composition(int $id): Response
    {
        // Les variables
        $liste_propositions = [];
        $donnees = [];

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id);

        // On récupère la liste des propositions par questionnaire
        foreach($questionnaireEvaluation as $question){
            $liste_propositions = $this->repository->getListePropositions(id_questionnaire: $question['id_questionnaire']);
            $donnees[] = [
                'id_question_evaluation' => $question['id_question_evaluation'],
                'question' => $question['question'],
                'id_type_questionnaire' => $question['id_type_questionnaire'],
                'proposition' => $liste_propositions,
            ];
        }

        // On récupère l'évaluation
        $evaluation = $this->repository->findEvaluation(id: $id);
        return $this->render(view: 'question_evaluation/composition.html.twig', parameters: [
            'evaluation' => $evaluation,
            'data' => $donnees,
        ]);
    }

    #[Route(path:'/resultat', name: self::PREFIX_NAME . "_resultat", methods: ["POST"])]
    public function resultat(Request $request): Response
    {
        $data = $request->request->all();
        $path_tableaudebord = '/tableaudebord';
        return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $path_tableaudebord]);
    }

}

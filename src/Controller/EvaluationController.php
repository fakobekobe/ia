<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\EvaluationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\EvaluationType;
use App\Form\CorrectionType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/evaluation')]
#[IsGranted('IS_AUTHENTICATED')]
final class EvaluationController extends AbstractController
{
    private const PREFIX_NAME = 'app_evaluation';
    private const TYPEFORM = EvaluationType::class;
    private TraitementControlleur $controlleur;
    private EvaluationRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new EvaluationRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        // Gestion du cas du champ select ----------------------
        $discipline = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'discipline');         
        $periode = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'periode', methode: "findSelectPeriodeAcademique");         
        $classe = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'classe', methode: "findSelectClasse");         
        $filiere = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'filiere', methode: "findSelectFiliere");         
        //-----------------------------------------------------------------

        $contenu = $this->controlleur->ajouter(
            request: $request, 
            repository: $this->repository, 
            em: $this->em, 
            typeForm: self::TYPEFORM,
            donnees: ['form_type', null, [$discipline, $periode, $classe, $filiere]],
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(view: 'evaluation/index.html.twig', parameters: [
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
        // On affiche les évaluatoins de l'année courante
        $id_anneeCourante = $this->repository->findAnneeAcademique()->getId();
        $critaires = ['anneeacademique' => $id_anneeCourante]; 
        return $this->controlleur->liste($this->repository, $critaires);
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
        $discipline = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'discipline');         
        $periode = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'periode', methode: "findSelectPeriodeAcademique");         
        $classe = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'classe', methode: "findSelectClasse");         
        $filiere = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'evaluation', champ: 'filiere', methode: "findSelectFiliere");         
        //-----------------------------------------------------------------

        return $this->controlleur->modifier(
            objetRepo: $this->repository, 
            em: $this->em,  
            request: $request, 
            id: $id,
            formType: self::TYPEFORM,
            nomFormulaire : "form_type",
            mixe: [$discipline, $periode, $classe, $filiere],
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

    #[Route(path: "/select", name: self::PREFIX_NAME . "_select", methods: ["POST"])]
    public function select(Request $request): Response
    {
        /**
         * Cette méthode du controller permet la sélection des options d'un select
         */
        return $this->controlleur->select_evaluation(
            request: $request,
            objetRepo: $this->repository
        );
    }

    /**
     * Fonction Interne permettant la création du tableau de gestion du select
     */
    private function getObjetSelect(Request $request, ServiceEntityRepository $repo, string $formType, string $champ, string $methode = "findSelect"): ?array
    {
        $objet = null; // La variable contenu l'objet
        if($request->isMethod(method: 'POST'))
        {
            // On récupère l'id du champ select
            $id_objet = (int)(($request->request->all())[$formType][$champ]);   

            // On récupère l'objet 
            $objet = $repo->$methode(id: $id_objet);

            // On définit les données à retourner
            if($objet)
            {
                $objet = [
                'libelle' => $champ,
                'objet' => $objet
                ];
            }
            
        } 
        return $objet;
    }

    //----------------- GESTION DES EVALUATIONS DES INSCRITS -----------------------------
    #[Route(path: "/courante", name: self::PREFIX_NAME . "_courante", methods: ["GET"])]
    public function courante(Request $request): Response
    {
        /**
         * Cette méthode du controller permet l'affichage de la page liste
         */
        return $this->render(view: 'evaluation/liste.html.twig', parameters: []);
    }

    #[Route(path: "/courante/liste", name: self::PREFIX_NAME . "_liste_courante", methods: ["GET"])]
    public function listecourante(Request $request): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        $id_user = $this->getUser()->getId();
        $id_anneecourante = $this->repository->findAnneeAcademique()->getId();
        return $this->controlleur->liste_courante($this->repository, $id_user, $id_anneecourante);
    }

    //----------------- GESTION DES RESULTATS DES INSCRITS -----------------------------
    #[Route(path: "/resultat", name: self::PREFIX_NAME . "_resultat", methods: ["GET"])]
    public function resultat(Request $request): Response
    {
        /**
         * Cette méthode du controller permet l'affichage de la page liste
         */
        return $this->render(view: 'evaluation/resultat.html.twig', parameters: []);
    }

    #[Route(path: "/resultat/liste", name: self::PREFIX_NAME . "_liste_resultat", methods: ["GET"])]
    public function listeresultat(Request $request): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        $id_user = $this->getUser()->getId();
        $id_anneecourante = $this->repository->findAnneeAcademique()->getId();
        $id_type_questionnaire = $this->repository->getIdTypeQuestionnaire();
        $id_type_questionnaire_fichier = $this->repository->getIdTypeQuestionnaireFichier();
        return $this->controlleur->liste_resultat($this->repository, $id_user, $id_anneecourante, $this->em, $id_type_questionnaire, $id_type_questionnaire_fichier);
    }

    //------------------- GESTION DE LA CORRECTION DES EVALUATIONS ------------------------
    #[Route(path: '/correction', name: self::PREFIX_NAME . "_correction", methods: ['GET', 'POST'])]
    public function correction(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter_correction_evaluation(
            request: $request, 
            repository: $this->repository, 
            typeForm: CorrectionType::class,
            donnees: ['form_type']
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(view: 'evaluation/correction.html.twig', parameters: [
                'form' => $contenu['form']->createView(),
            ]);
        }
        
    }
    
}

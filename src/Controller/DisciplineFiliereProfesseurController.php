<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\DisciplineFiliereProfesseurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\DisciplineFiliereProfesseurType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/discipline-filiere-professeur')]
#[IsGranted('IS_AUTHENTICATED')]
final class DisciplineFiliereProfesseurController extends AbstractController
{
    private const PREFIX_NAME = 'app_discipline_filiere_professeur';
    private const TYPEFORM = DisciplineFiliereProfesseurType::class;
    private TraitementControlleur $controlleur;
    private DisciplineFiliereProfesseurRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new DisciplineFiliereProfesseurRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        // Gestion du cas du champ select ----------------------
        $select = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'discipline_filiere_professeur', champ: 'discipline');         
        //-----------------------------------------------------------------

        $contenu = $this->controlleur->ajouter(
            request: $request, 
            repository: $this->repository, 
            em: $this->em, 
            typeForm: self::TYPEFORM,
            donnees: ['form_type', null, $select],
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(view: 'discipline_filiere_professeur/index.html.twig', parameters: [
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
        $select = $this->getObjetSelect(request: $request, repo: $this->repository, formType: 'discipline_filiere_professeur', champ: 'discipline');       
        //-----------------------------------------------------------------

        return $this->controlleur->modifier(
            objetRepo: $this->repository, 
            em: $this->em,  
            request: $request, 
            id: $id,
            formType: self::TYPEFORM,
            nomFormulaire : "form_type",
            mixe: $select,
            propriete: 'DisciplineFiliere',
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

    /**
     * Fonction Interne permettant la création du tableau de gestion du select
     */
    private function getObjetSelect(Request $request, ServiceEntityRepository $repo, string $formType, string $champ): ?array
    {
        $objet = null; // La variable contenu l'objet
        if($request->isMethod(method: 'POST'))
        {
            // On récupère l'id du champ select
            $id_objet = (int)(($request->request->all())[$formType][$champ]);   

            // On récupère l'objet 
            $objet = $repo->findSelect(id: $id_objet);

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

    #[Route(path: "/select", name: self::PREFIX_NAME . "_select", methods: ["POST"])]
    public function select(Request $request): Response
    {
        /**
         * Cette méthode du controller permet la sélection des options d'un select
         */
        return $this->controlleur->select(
            request: $request,
            objetRepo: $this->repository
        );
    }
}

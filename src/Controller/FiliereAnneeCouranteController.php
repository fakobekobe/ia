<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\FiliereAnneeCouranteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\FiliereAnneeCouranteType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/filiere-annee-courante')]
#[IsGranted('IS_AUTHENTICATED')]

final class FiliereAnneeCouranteController extends AbstractController
{
    private const PREFIX_NAME = 'app_filiere_annee_courante';
    private const TYPEFORM = FiliereAnneeCouranteType::class;
    private TraitementControlleur $controlleur;
    private FiliereAnneeCouranteRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new FiliereAnneeCouranteRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter(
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
            return $this->render(view: 'filiere_annee_courante/index.html.twig', parameters: [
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
        return $this->controlleur->modifier(
            objetRepo: $this->repository, 
            em: $this->em,  
            request: $request, 
            id: $id,
            formType: self::TYPEFORM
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
        return $this->controlleur->select(
            request: $request,
            objetRepo: $this->repository
        );
    }
}

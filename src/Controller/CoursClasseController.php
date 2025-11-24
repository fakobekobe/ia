<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\CoursClasseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\CoursClasseType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/cours-classe')]
#[IsGranted('IS_AUTHENTICATED')]
final class CoursClasseController extends AbstractController
{
    private const PREFIX_NAME = 'app_cours_classe';
    private const TYPEFORM = CoursClasseType::class;
    private TraitementControlleur $controlleur;
    private CoursClasseRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new CoursClasseRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter_cours_classe(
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
            return $this->render(view: 'cours_classe/index.html.twig', parameters: [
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
        return $this->controlleur->liste_cours_classe($this->repository, $this->getUser()->getId());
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
        return $this->controlleur->modifier_cours_classe(
            objetRepo: $this->repository, 
            em: $this->em,  
            request: $request, 
            id: $id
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
        $id_classe = $request->request->get(key: 'id');
        $id_classe = $id_classe ?: 0;
        $label = $request->request->get(key: 'label');
        $id_user = $this->getUser()->getId();

        return $this->repository->actionSelect(label: $label, mixe: [$id_user, $id_classe]);
    }

    #[Route(path:'/disponible', name: self::PREFIX_NAME . "_disponible", methods:["GET"])]
    public function disponible(Request $request): Response
    {        
        /**
         * Cette méthode du controller permet l'affichage de la page liste
         */
        return $this->render(view: 'cours_classe/liste.html.twig', parameters: []);
    }

    #[Route(path: "/disponible/liste", name: self::PREFIX_NAME . "_liste_disponible", methods: ["GET"])]
    public function listecourante(Request $request): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        $id_user = $this->getUser()->getId();
        return $this->controlleur->liste_disponible($this->repository, $id_user);
    }

}

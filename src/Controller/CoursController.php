<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\CoursRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\CoursType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/cours')]
#[IsGranted('IS_AUTHENTICATED')]
final class CoursController extends AbstractController
{
    private const PREFIX_NAME = 'app_cours';
    private const TYPEFORM = CoursType::class;
    private TraitementControlleur $controlleur;
    private CoursRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new CoursRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $data = null;
        if($request->isMethod(method: 'POST'))
        {            
            $file = $request->files->all(); // Le tableau des fichiers
            $data['image'] = $file['image'];
            $data['user'] = $this->getUser(); // On récupère l'utilisateur connecté
        }        

        $contenu = $this->controlleur->ajouter(
            request: $request, 
            repository: $this->repository, 
            em: $this->em, 
            typeForm: self::TYPEFORM,
            donnees: ['form_type', null, null, $data],
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(view: 'cours/index.html.twig', parameters: [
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
        return $this->controlleur->liste($this->repository, ['professeur' => $this->getUser()]);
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
        $data = null;
        if($request->isMethod(method: 'POST'))
        {            
            $file = $request->files->all(); // Le tableau des fichiers
            $data['image'] = $file['image'];
        } 
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        return $this->controlleur->modifier_fichier(
            request: $request, 
            repository: $this->repository, 
            em: $this->em,  
            typeForm: self::TYPEFORM,
            donnees: [$id, 'form_type', $data]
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

    #[Route(path:'/telecharger/{id}', name: self::PREFIX_NAME . "_telecharger", methods: ["GET", "POST"], requirements: ['id' => '[0-9]+'])]
    public function telecharger(int $id): Response
    {
        /**
         * Cette méthode du controller permet le téléchargement de fichier
         * use Symfony\Component\HttpFoundation\BinaryFileResponse;
         * $this->file() est une méthode de BinaryFileResponse
         * $objet->getPathFichier() est le chemin absolu du fichier
         */
        $objet = $this->repository->findOneBy(criteria: ['id' => $id]);
        return $this->file(file: $objet->getPathFichier());
    }
}

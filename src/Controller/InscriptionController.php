<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\InscriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Form\InscriptionType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/inscription')]
#[IsGranted('IS_AUTHENTICATED')]
final class InscriptionController extends AbstractController
{
    private const PREFIX_NAME = 'app_inscription';
    private const TYPEFORM = InscriptionType::class;
    private TraitementControlleur $controlleur;
    private InscriptionRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new InscriptionRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        //dd($this->repository->findAllInscriptionByAnneeAcademique(id_anneeAcademique: 1));
        $contenu = $this->controlleur->index_inscription(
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
            return $this->render(view: 'inscription/index.html.twig', parameters: [
            'form' => $contenu['form']->createView(),
        ]);
        }
        
    }

    #[Route(path:'/liste/{id}', name: self::PREFIX_NAME . "_liste", methods:["GET"], requirements: ['id' => '[0-9]+'])]
    public function liste(int $id): Response
    {        
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controlleur->liste($this->repository, ['anneeAcademique' => $id]);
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
}

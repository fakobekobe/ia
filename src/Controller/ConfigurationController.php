<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\ConfigurationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\ConfigurationType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path:'/configuration')]
#[IsGranted('IS_AUTHENTICATED')]
final class ConfigurationController extends AbstractController
{
    private const PREFIX_NAME = 'app_configuration';
    private const TYPEFORM = ConfigurationType::class;
    private TraitementControlleur $controlleur;
    private ConfigurationRepository $repository;

    public function __construct(
        private FormFactoryInterface $form, 
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        )
    {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new ConfigurationRepository(registry: $this->registry);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter_configuration(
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
            return $this->render(view: 'configuration/index.html.twig', parameters: [
                'form' => $contenu['form']->createView(),
            ]);
        }
        
    }

    #[Route(path: '/check', name: self::PREFIX_NAME . '_check', methods: ["GET","POST"])]
    public function check() : Response
    {
        /**
         * Cette méthode check permet le chargement des données pour l'affichage du formulaire
         */
        $data = [];
        $objet = $this->repository->new();

        if($objet->getId())
        {
            $data['denomination'] = $objet->getDenomination();
            $data['sigle'] = $objet->getSigle();
            $data['contact'] = $objet->getContact();
            $data['adresse'] = $objet->getAdresse();
            $data['anneeCourante'] = $objet->getAnneeCourante();
            $data['typeQuestionnaireQCM'] = $objet->getTypeQuestionnaireQCM();
            $data['typeQuestionnaireTEXTE'] = $objet->getTypeQuestionnaireTEXTE();
            $data['typeQuestionnaireFICHIER'] = $objet->getTypeQuestionnaireFICHIER();
        }

        return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $data]);
    }
}

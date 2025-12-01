<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementConfiguration extends TraitementAbstrait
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
        return [];
    }

    protected function chaine_data(mixed ...$donnees): string
    {        
        return '';
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $data = $donnees['donnees'][1];
        $objet = $this->repository->new();
        $message = "Votre modification a été effectuée avec succès";

        $objet->setDenomination($data['denomination']);
        $objet->setSigle($data['sigle']);
        $objet->setContact($data['contact']);
        $objet->setAdresse($data['adresse']);
        $objet->setAnneeCourante($data['anneeCourante'] ?: 1);
        $objet->setTypeQuestionnaireQCM($data['typeQuestionnaireQCM'] ?: 1);
        $objet->setTypeQuestionnaireTEXTE($data['typeQuestionnaireTEXTE'] ?: 1);
        $objet->setTypeQuestionnaireFICHIER($data['typeQuestionnaireFICHIER'] ?: 1);

        if(!$objet->getId())
        {
            $this->em->persist(object: $objet);
            $message = "Votre enregistrement a été effectué avec succès";
        }
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => $message
        ]);
    }
}
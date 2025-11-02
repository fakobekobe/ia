<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementOrdre extends TraitementAbstrait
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
        $propriete = "get" . ucfirst(string: $donnees[1]);
        $objet['id'] = ($donnees[0])->getId();
        $objet[$donnees[1]] = ($donnees[0])->$propriete();
        return $objet;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $objet = $this->form->getData();
        $objet->setLibelle($objet->getLibelle() ?? '');
        $this->em->persist(object: $objet);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    public function actionModifier(mixed ...$donnees) : JsonResponse
    {        
        if($this->form->isSubmitted() and $this->form->isValid()) 
        {   
            return $this->actionModifierSucces(objet: $donnees[0]);                   
               
        }else{
            return $this->actionModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    public function actionModifierSucces(mixed $objet = null): JsonResponse
    {
        $objet->setLibelle($objet->getLibelle() ?? '');
        $this->em->flush();
        return new JsonResponse(data: ['code' => self::SUCCES]);
    }
}
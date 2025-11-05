<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementCorrection extends TraitementAbstrait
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
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); 

        foreach($donnees[0] as $data)
        {
            $questionnaire = $data->getProposition()->getQuestionnaire()->getId();
            $proposition = $data->getProposition()->getId();
            $contenu = nl2br(string: htmlspecialchars(string: $data->getProposition()->getContenu()));
            
            $nom = $questionnaire . ' => ' . $proposition . ' => ' . $contenu;
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $questionnaire . $separateur . 
            $proposition . $separateur . 
            $contenu . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        if($this->repository->existePropositionById($donnees['donnees'][0]))
        {
            return new JsonResponse(data: ['code' => self::ECHEC, 'erreur' => 'Cette proposition existe déjà.']);
        }

        $objet = $this->repository->new();
        $proposition = $this->repository->findPropositionById($donnees['donnees'][0]);
        $objet->setProposition($proposition);
        $this->em->persist(object: $objet);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}
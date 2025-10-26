<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementCours extends TraitementAbstrait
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
        $objet['id'] = ($donnees[0])->getId();
        $objet['titre'] = ($donnees[0])->getTitre();
        return $objet;
    }

    protected function chaine_data(mixed ...$donnees): string
    {        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets

        foreach($donnees[0] as $data)
        {
            $titre = ucfirst(string: htmlspecialchars(string: $data->getTitre()));
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $titre . $separateur . 
            'fichier' . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $titre) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        // On lève une exception au cas ou il n'y a pas de fichier uploader
        if(! $donnees['donnees'][2]['image'])
        {
            return new JsonResponse(data: [
                'code' => self::EXCEPTION,
                'exception' => "Veuillez sélectionner un fichier.",
            ]);
        }

        // On récupère l'objet
        $data = $this->form->getData();

        // On sauvegarde le fichier , $donnees['donnees'][2]['image'] est l'objet image
        $nomDuFichier = Utilitaire::verifier_images(image: $donnees['donnees'][2]['image'], path: Utilitaire::getPathImage(), extensions: Utilitaire::EXTENSIONS_DONNEES, taille: Utilitaire::TAILLE_FICHIER);
        
        if(empty($data->getId()))
        {
            // On ajoute l'objet
            $data->setProfesseur(professeur: $donnees['donnees'][2]['user']);
            $data->setFichier(fichier: $nomDuFichier);
            $this->em->persist(object: $data);
            $this->em->flush();

        }else{
            // On modifie la configuration
            // On supprime l'ancien fichier si elle existe
            if($nomDuFichier and $data->getFichier())
            {
                $path = Utilitaire::getPathImage() . DIRECTORY_SEPARATOR . $data->getFichier();
                Utilitaire::supprime_image(path: $path);
                $data->setFichier($nomDuFichier);
            }
            $this->em->flush();
        }

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }
}
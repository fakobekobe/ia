<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Configuration;

class TraitementQuestionnaire extends TraitementAbstrait
{
    public function __construct(
        protected ?EntityManagerInterface $em = null,
        protected ?FormInterface $form = null,
        protected ?ServiceEntityRepository $repository = null

    ) {
        parent::__construct(em: $this->em, form: $this->form, repository: $this->repository);
    }

    protected function getObjet(mixed ...$donnees): array
    {

        $objet['id'] = ($donnees[0])->getId();
        $objet['professeur'] = ($donnees[0])->getProfesseur()->getId();

        $id_filiere = ($donnees[0])->getFiliere()->getId();
        $liste = $this->repository->getListeFilieres(id_professeur: $objet['professeur']);
        $objet['filiere'] = $liste ? Utilitaire::getOptionsSelect(objet: $liste, label: 'Filiere', index: $id_filiere) : "<option value=\"\">--- Filière ---</option>";

        $objet['typequestionnaire'] = ($donnees[0])->getTypequestionnaire()->getId();
        $objet['question'] = ($donnees[0])->getQuestion();

        return $objet;
    }

    protected function chaine_data(mixed ...$donnees): string
    {
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets
        $configuration_repo = $this->em->getRepository(Configuration::class);
        $id_type_questionnaire_fichier = $configuration_repo->findOneBy(criteria: ['id' => 1])->getTypeQuestionnaireFICHIER();
        $lien = "";

        foreach ($donnees[0] as $data) {
            $professeur = ucfirst(string: htmlspecialchars(string: $data->getProfesseur()->getNomComplet()));
            $filiere = ucfirst(string: htmlspecialchars(string: $data->getFiliere()->getDescription()));
            $type = htmlspecialchars(string: $data->getTypequestionnaire()->getType());
            $id_type_questionnaire = $data->getTypequestionnaire()->getId();
            $question = nl2br(string: htmlspecialchars(string: $data->getQuestion()));
            $date = $data->getDateAffichage();

            $nom = $professeur . ' => ' . $filiere . ' => ' . $type;

            if($id_type_questionnaire == $id_type_questionnaire_fichier)
            {
                $lien = $this->lien_b(id: $data->getId(), nom: $nom);
            }else{
                $lien = $this->lien_a(id: $data->getId(), nom: $nom);
            }

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .=  $data->getId() . $separateur .
                $professeur . $separateur .
                $filiere . $separateur .
                $type . $separateur .
                $question . $separateur .
                $date . $separateur .
                $lien . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees): JsonResponse
    {
        $data = $this->form->getData();
        $data->setFiliere($donnees['donnees'][1]['objet']);
        $this->em->persist(object: $data);
        $this->em->flush();

        // On enregistre les fichier_questionnaire de l'objet au cas ou il y en a
        if ($donnees['donnees'][1]['fichiers']) {
            foreach ($donnees['donnees'][1]['fichiers']['fichier'] as $fichier) {
                // On sauvegarde le fichier dans le repertoire sur le serveur et on récupère le path du fichier
                $nomDuFichier = Utilitaire::verifier_images(image: $fichier, path: Utilitaire::getPathImage(), extensions: Utilitaire::EXTENSIONS_DONNEES, taille: Utilitaire::TAILLE_FICHIER);
                $fichier_questionnaire = $this->repository->fichier_questionnaire();
                $fichier_questionnaire->setQuestionnaire($data);
                $fichier_questionnaire->setFichier($nomDuFichier);

                $this->em->persist(object: $fichier_questionnaire);
                $this->em->flush();
            }
        }

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white text-secondary addBtn h1" title="Ajouter une proposition" data-id="$id"><i class="typcn typcn-plus"></i></a>
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

    protected function lien_b(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="mr-1 text-warning viewBtn h1" title="Afficher fichier" data-id="$id"><i class="typcn typcn-eye"></i></a>
        <a href="#" class="mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }


    public function actionModifier(mixed ...$donnees): JsonResponse
    {
        if ($donnees[0]) {
            return $this->actionModifierSucces(objet: $donnees);
        } else {
            return $this->actionAjouterEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    public function actionModifierSucces(mixed $objet = null): JsonResponse
    {
        // On vérifie si un fichier a été uploader, on suprime l'ancien et on sauvegarde le nouveau

        if ($objet[1]['fichiers']) {
            $data = $objet[1]['objet']; // On récupère l'objet cours

            // On supprime les fichier_questionnaire du questionnaire
            $this->supprimer_fichier(repository: $this->repository, em: $this->em, id_questionnaire: $data->getId());

            // On enregistre les fichier_questionnaire de l'objet au cas ou il y en a après les avoir supprimer
            foreach ($objet[1]['fichiers']['fichier'] as $fichier) {
                // On sauvegarde le fichier dans le repertoire sur le serveur et on récupère le path du fichier
                $nomDuFichier = Utilitaire::verifier_images(image: $fichier, path: Utilitaire::getPathImage(), extensions: Utilitaire::EXTENSIONS_DONNEES, taille: Utilitaire::TAILLE_FICHIER);

                if (!$nomDuFichier) {
                    return new JsonResponse(data: ['code' => self::EXCEPTION, 'exception' => "Ce fichier {$fichier->getClientOriginalName()} présente une erreur."]);
                }

                $fichier_questionnaire = $this->repository->fichier_questionnaire();
                $fichier_questionnaire->setQuestionnaire($data);
                $fichier_questionnaire->setFichier($nomDuFichier);

                $this->em->persist(object: $fichier_questionnaire);
                $this->em->flush();
            }
        }

        $this->em->flush();

        return new JsonResponse(data: ['code' => self::SUCCES]);
    }

    protected function actionSupprimerSucces(mixed $objet): JsonResponse
    {
        // On supprime les fichier_questionnaire du questionnaire
        $this->supprimer_fichier(repository: $this->repository, em: $this->em, id_questionnaire: $objet->getId());

        $this->em->remove(object: $objet);
        $this->em->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    private function supprimer_fichier(ServiceEntityRepository $repository, EntityManagerInterface $em, int $id_questionnaire): void
    {
        // On récupère la liste des fichier_questionnaire de l'objet
        $liste_fichier_questionnaire = $repository->getListeFichierQuestionnaireByQuestionnaire($id_questionnaire);

        // On supprime les fichiers
        foreach ($liste_fichier_questionnaire as $fq) {
            $path = Utilitaire::getPathImage() . DIRECTORY_SEPARATOR . $fq->getFichier();
            Utilitaire::supprime_image(path: $path);
            $em->remove(object: $fq);
            $em->flush();
        }
    }
}

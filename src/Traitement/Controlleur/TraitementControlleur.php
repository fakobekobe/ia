<?php

namespace App\Traitement\Controlleur;

use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class TraitementControlleur
{
    public function __construct(private ?FormFactoryInterface $formFactory = null) {}

    public function ajouter(
        Request $request,
        ServiceEntityRepository $repository,
        EntityManagerInterface $em,
        string $typeForm,
        mixed ...$donnees,
    ): array {
        $objet = $repository->new();
        $form = $this->formFactory->create(type: $typeForm, data: $objet, options: [
            'attr' => ['id' => $donnees['donnees'][0]], //$donnees['donnees'][0] = idForm = form_type
        ]);

        $form->handleRequest(request: $request);
        $retour['form'] = $form;

        if ($form->isSubmitted()) {
            $estValide = $form->isValid();
            $objet = null;

            // Gestion des cas avec fichier
            if ($donnees['donnees'][3] ?? null) {
                $objet = $donnees['donnees'][3];
                if ($form->get(name: 'titre')->getData()) {
                    $estValide = true;
                }
            } else {
                //Gestion du cas du select lorsque la variable $donnees existe ----------------------  
                if ($donnees['donnees'][2] ?? null) {
                    $erreur = Utilitaire::getErreur(form: $form);
                    if (count(value: $erreur) <= 1 && $erreur[$donnees['donnees'][2]['libelle']] && $donnees['donnees'][2]['objet']) {
                        $estValide = true;
                        $objet = $donnees['donnees'][2]['objet'];
                    }
                }
                //--------------------------------------------------------------------------------
            }

            // Initialisation du traitement
            $repository->initialiserTraitement(em: $em, form: $form, repository: $repository);

            /**  
             * On initialise la variable pour le hashage du mot de passe de l'utilisateur. 
             * Cas des entités ELeve, Professeur et Superviseur
             * $donnees['donnees'][0] = $userPasswordHasher ou null
             */
            $userPasswordHasher = $donnees['donnees'][1] ?? null;

            // Appel et récupération des données de la méthode du traitement
            $retour['reponse'] = ($repository->getTraitement())->actionAjouter($estValide, $userPasswordHasher, $objet);
        } else {
            $retour['reponse'] = null;
        }

        return $retour;
    }

    /**
     * liste est une méthode qui permet la gestion de l'affichage de la liste des objets
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @return \Symfony\Component\HttpFoundation\Response une liste d'objet ou une liste vide
     */
    public function liste(mixed ...$donnees): Response //ServiceEntityRepository $objetRepo, ?array $critaire = null, string $propriete
    {
        $critaire = $donnees[1] ?? [];
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        ($donnees[0])->initialiserTraitement(repository: $donnees[0]); // $donnees[0] = $objetRepo

        // On récupère la liste des objets
        $liste = ($donnees[0])->findBy(criteria: $critaire, orderBy: ['id' => "DESC"]);
        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        $propriete = $donnees[2] ?? null; // $donnees[2] est la propriété de l'objet
        //return new JsonResponse(data: ['code' => 'SUCCES', 'data' => 'ok']);
        return (($donnees[0])->getTraitement())->actionLister($liste, $propriete);
    }

    /**
     * check est une méthode qui permet la gestion du chargement des données pour la modification du formulaire
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param mixed $id
     * @return \Symfony\Component\HttpFoundation\Response Un objet contenu les champs du formulaire
     */
    public function check(ServiceEntityRepository $objetRepo, mixed $id, ?string $propriete = null): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initialiserTraitement(repository: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->actionCheck($id, $propriete);
    }

    /**
     * modifier est une méthode qui permet la modification du formulaire
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param int $id
     * @param string $formType
     * @param string $nomFormulaire
     * @return \Symfony\Component\HttpFoundation\Response Le code SUCCES ou ECHEC
     */
    public function modifier(
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        Request $request,
        int $id,
        string $formType,
        string $nomFormulaire = "form_type",
        mixed $mixe = null,
        ?string $propriete = null,
        ?UserPasswordHasherInterface $userPasswordHasher = null
    ): Response {
        $objet = $objetRepo->findOneBy(criteria: ['id' => $id]);
        $form = $this->formFactory->create(type: $formType, data: $objet, options: [
            'attr' => ['id' => $nomFormulaire]
        ]);

        $form->handleRequest(request: $request);
        $is_select = false;
        //Gestion du cas du select lorsque la variable $mixe existe ----------------------  
        if ($mixe) {
            $erreur = Utilitaire::getErreur(form: $form);
            if (count(value: $erreur) <= 1 && $erreur[$mixe['libelle']] && $mixe['objet']) {
                $propriete = 'set' . $propriete;
                $objet->$propriete($mixe['objet']);
                $is_select = true;
            }
        }
        //--------------------------------------------------------------------------------
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initialiserTraitement(form: $form, em: $em);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->actionModifier($objet, $is_select, $userPasswordHasher);
    }

    public function modifier_fichier(
        Request $request,
        ServiceEntityRepository $repository,
        EntityManagerInterface $em,
        string $typeForm,
        mixed ...$donnees,
    ): Response {
        $objet = $repository->findOneBy(criteria: ['id' => $donnees['donnees'][0]]);
        $form = $this->formFactory->create(type: $typeForm, data: $objet, options: [
            'attr' => ['id' => $donnees['donnees'][1]],
        ]);

        $form->handleRequest(request: $request);

        $estValide = null;
        // Gestion des cas avec fichier
        $donnees['donnees'][1] = $objet;
        if ($form->get(name: 'titre')->getData()) {
            $estValide = true;
        }

        // Initialisation du traitement
        $repository->initialiserTraitement(em: $em, form: $form, repository: $repository);

        // Appel et récupération des données de la méthode du traitement
        return ($repository->getTraitement())->actionModifier($estValide, $donnees);
    }

    /**
     * supprimer est une méthode qui permet la suppression d'un objet
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function supprimer(ServiceEntityRepository $objetRepo, EntityManagerInterface $em, int $id): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initialiserTraitement(em: $em, repository: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->actionSupprimer($id);
    }

    /**
     * select est une méthode qui permet la gestion de la sélection d'une liste déroulante d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @return Response est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function select(Request $request, ServiceEntityRepository $objetRepo): Response
    {
        // On récupère les paramètres du formulaire envoyé depuis le js
        $id = $request->request->get(key: 'id');
        $id = $id ?: 0;
        $label = $request->request->get(key: 'label');

        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initialiserTraitement(repository: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action

        return $objetRepo->actionSelect(label: $label, mixe: $id);
    }
}

<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Traitement\Controlleur\TraitementControlleur;
use Symfony\Component\Form\FormFactoryInterface;
use App\Repository\QuestionEvaluationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\QuestionEvaluationType;
use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/question-evaluation')]
#[IsGranted('IS_AUTHENTICATED')]

final class QuestionEvaluationController extends AbstractController
{
    private const PREFIX_NAME = 'app_question_evaluation';
    private const TYPEFORM = QuestionEvaluationType::class;
    private int $type_questionnaire = 0;
    private int $type_questionnaire_fichier = 0;
    private TraitementControlleur $controlleur;
    private QuestionEvaluationRepository $repository;

    public function __construct(
        private FormFactoryInterface $form,
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
    ) {
        $this->controlleur = new TraitementControlleur(formFactory: $this->form);
        $this->repository = new QuestionEvaluationRepository(registry: $this->registry);
        $this->type_questionnaire = $this->repository->getIdTypeQuestionnaire();
        $this->type_questionnaire_fichier = $this->repository->getIdTypeQuestionnaireFichier();
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function ajouter(Request $request): Response
    {
        $contenu = $this->controlleur->ajouter_questionnaire_evaluation(
            request: $request,
            repository: $this->repository,
            em: $this->em,
            typeForm: self::TYPEFORM,
            donnees: ['form_type'],
        );

        if ($contenu['reponse'] instanceof Response) {
            return $contenu['reponse'];
        } else {
            return $this->render(view: 'question_evaluation/index.html.twig', parameters: [
                'form' => $contenu['form']->createView(),
            ]);
        }
    }

    #[Route(path: '/liste', name: self::PREFIX_NAME . "_liste", methods: ["GET"])]
    public function liste(): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controlleur->liste($this->repository, null);
    }

    #[Route(path: '/check/{id}', name: self::PREFIX_NAME . '_check', methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function check(int $id): Response
    {
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controlleur->check(objetRepo: $this->repository, id: $id);
    }

    #[Route(path: '/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function modifier(Request $request, int $id): Response
    {
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        // Gestion du cas du champ select ----------------------
        return $this->controlleur->modifier_questionnaire_evaluation(
            objetRepo: $this->repository,
            em: $this->em,
            request: $request,
            id: $id,
            formType: self::TYPEFORM,
            nomFormulaire: "form_type",
        );
    }

    #[Route(path: '/supprimer/{id}', name: self::PREFIX_NAME . "_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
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

    #[Route(path: '/composition/{id}', name: self::PREFIX_NAME . "_composition", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function composition(Request $request, int $id, CsrfTokenManagerInterface $csrfTokenManagerInterface): Response
    {
        if (!$this->isCsrfTokenValid("_auth$id", $csrfTokenManagerInterface->getToken("_auth$id")->getValue())) {
            $this->redirectToRoute(route: 'app_evaluation_courante');
        }

        // Les variables
        $liste_propositions = [];
        $donnees = [];
        $cpt = 0;
        $view = 'composition';

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id);

        // On récupère la liste des propositions par questionnaire
        foreach ($questionnaireEvaluation as $question) {
            $liste_propositions = $this->repository->getListePropositions(id_questionnaire: $question['id_questionnaire']);
            $donnees[$cpt] = [
                'id_question_evaluation' => $question['id_question_evaluation'],
                'question' => $question['question'],
                'id_type_questionnaire' => (int)$question['id_type_questionnaire'],
                'proposition' => $liste_propositions,
            ];

            if ((int)$question['id_type_questionnaire'] == $this->type_questionnaire_fichier) {
                $liste_fichier = [];
                $view = 'composition_fichier';

                $liste = $this->repository->getListeFichierQuestionnaireByQuestionnaire(id_questionnaire: $question['id_questionnaire']);

                foreach ($liste as $fichier) {
                    $liste_fichier[] = Utilitaire::telecharger_fichier(path: $fichier->getId(), url: "questionnaire", texte: $fichier->getFichier(), taille: "h4");
                }

                $donnees[$cpt]['fichier'] = $liste_fichier;
            }
            $cpt++;
        }

        // On récupère l'évaluation
        $evaluation = $this->repository->findEvaluation(id: $id);

        return $this->render(view: "question_evaluation/{$view}.html.twig", parameters: [
            'evaluation' => $evaluation,
            'data' => $donnees,
            'id_type_questionnaire' => $this->type_questionnaire,
            'id_type_questionnaire_fichier' => $this->type_questionnaire_fichier,
        ]);
    }

    #[Route(path: '/resultat', name: self::PREFIX_NAME . "_resultat", methods: ["POST"])]
    public function resultat(Request $request): Response
    {
        // Les variables
        $cpt = 0;
        $data = $request->request->all();
        $files = $request->files->all();
        $id_evaluation = $data['id'];

        // On récupère l'inscription 
        $id_annee_academique = $this->repository->findAnneeAcademique()->getId(); // Annéée academique en cours
        $inscription = $this->repository->getInscription(id_user: $this->getUser()->getId(), id_annee_academique: $id_annee_academique);

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id_evaluation);

        // On récupère la liste des propositions par questionnaire
        foreach ($questionnaireEvaluation as $question) {

            // On récupère chaque réponse de l'élève
            if (!empty($data['choix' . $cpt])) {
                foreach ($data['choix' . $cpt] as $choix) {
                    // On enregistre la réponse pour les QCM
                    $reponse = $this->repository->getNewReponse();
                    $reponse->setInscription(inscription: $inscription);
                    $reponse->setQuestionnaireEvaluation(questionnaireEvaluation: $this->repository->findOneBy(criteria: ['id' => $question['id_question_evaluation']]));
                    $reponse->setProposition(proposition: $this->repository->getProposition(id_proposition: $choix));
                    $reponse->setNote(note: 0);

                    $this->em->persist(object: $reponse);
                    $this->em->flush();
                }
            } elseif (!empty($data['texte' . $cpt]) and trim(string: $data['texte' . $cpt])) {
                //On enregistre la réponse pour le TEXTE
                $reponse = $this->repository->getNewReponse();
                $reponse->setInscription(inscription: $inscription);
                $reponse->setQuestionnaireEvaluation(questionnaireEvaluation: $this->repository->findOneBy(criteria: ['id' => $question['id_question_evaluation']]));
                $reponse->setContenu(contenu: $data['texte' . $cpt]);
                $reponse->setNote(note: 0);

                $this->em->persist(object: $reponse);
                $this->em->flush();
            } elseif (!empty($files['fichier' . $cpt])) {
                // On enregistre la réponse pour le FICHIER
                $reponse = $this->repository->getNewReponse();
                $reponse->setInscription(inscription: $inscription);
                $reponse->setQuestionnaireEvaluation(questionnaireEvaluation: $this->repository->findOneBy(criteria: ['id' => $question['id_question_evaluation']]));
                $reponse->setNote(note: 0);

                $this->em->persist(object: $reponse);
                $this->em->flush();

                // On enregistre tous les fichier_reponse
                foreach ($files['fichier' . $cpt] as $fichier) {
                    // On sauvegarde le fichier dans le repertoire sur le serveur et on récupère le path du fichier
                    $nomDuFichier = Utilitaire::verifier_images(image: $fichier, path: Utilitaire::getPathImage(), extensions: Utilitaire::EXTENSIONS_DONNEES, taille: Utilitaire::TAILLE_FICHIER);
                    $fichier_reponse = $this->repository->fichier_reponse();
                    $fichier_reponse->setReponse(reponse: $reponse);
                    $fichier_reponse->setFichier(fichier: $nomDuFichier);

                    $this->em->persist(object: $fichier_reponse);
                    $this->em->flush();
                }
            } else {
                // Pas de réponse
                $reponse = $this->repository->getNewReponse();
                $reponse->setInscription(inscription: $inscription);
                $reponse->setQuestionnaireEvaluation(questionnaireEvaluation: $this->repository->findOneBy(criteria: ['id' => $question['id_question_evaluation']]));
                $reponse->setNote(note: 0);

                $this->em->persist(object: $reponse);
                $this->em->flush();
            }

            $cpt++;
        }

        $path_tableaudebord = '/tableaudebord'; // Path de la redirection

        return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $path_tableaudebord]);
    }

    #[Route(path: '/copie/{id}', name: self::PREFIX_NAME . "_copie", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function copie(Request $request, int $id, CsrfTokenManagerInterface $csrfTokenManagerInterface): Response
    {
        if (!$this->isCsrfTokenValid("_auth$id", $csrfTokenManagerInterface->getToken("_auth$id")->getValue())) {
            $this->redirectToRoute(route: 'app_evaluation_resultat');
        }

        // Les variables
        $liste_propositions = [];
        $donnees = [];
        $liste_id_reponses = [];
        $liste_questionnaires = [];
        $liste_reponses = [];
        $cpt = 0;
        $id_annee_academique = $this->repository->findAnneeAcademique()->getId();

        $inscription = $this->repository->getInscription(id_user: $this->getUser()->getId(), id_annee_academique: $id_annee_academique);

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id);

        // On récupère la liste des propositions par questionnaire
        foreach ($questionnaireEvaluation as $question) {
            $liste_propositions = $this->repository->getListePropositions(id_questionnaire: $question['id_questionnaire']);
            $donnees[] = [
                'id_question_evaluation' => $question['id_question_evaluation'],
                'question' => $question['question'],
                'id_type_questionnaire' => (int)$question['id_type_questionnaire'],
                'proposition' => $liste_propositions,
            ];

            $liste_reponses = $this->repository->findListeReponsesByQuestionnaireByInscription(id_evaluation: $id, id_questionnaire: $question['id_questionnaire'], id_inscription: $inscription->getId());

            // On ajoute les id des propositions
            if ($liste_propositions) {
                foreach ($liste_reponses as $r) {
                    $liste_id_reponses[] = $r->getProposition()->getId();
                }
            } else {
                $liste_questionnaires['question'][] = $question['question'];
                $liste_questionnaires['reponse'][] = ($liste_reponses[0])->getContenu();
            }
            $cpt++;
        }

        // On récupère l'évaluation
        $evaluation = $this->repository->findEvaluation(id: $id);
        return $this->render(view: 'question_evaluation/copie.html.twig', parameters: [
            'evaluation' => $evaluation,
            'data' => $donnees,
            'id_type_questionnaire' => $this->type_questionnaire,
            'liste_id_reponses' => $liste_id_reponses,
            'liste_questionnaires' => $liste_questionnaires,
        ]);
    }

    #[Route(path: '/correction/{id}', name: self::PREFIX_NAME . "_correction", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function correction(Request $request, int $id, CsrfTokenManagerInterface $csrfTokenManagerInterface): Response
    {
        if (!$this->isCsrfTokenValid("_auth$id", $csrfTokenManagerInterface->getToken("_auth$id")->getValue())) {
            $this->redirectToRoute(route: 'app_evaluation_resultat');
        }

        // Les variables
        $liste_propositions = [];
        $donnees = [];
        $liste_id_reponses = [];
        $liste_reponses = [];
        $liste_questionnaires['question'][] = [];
        $liste_questionnaires['reponse'][] = [];

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id);

        // On récupère la liste des propositions par questionnaire
        foreach ($questionnaireEvaluation as $question) {
            $liste_propositions = $this->repository->getListePropositions(id_questionnaire: $question['id_questionnaire']);
            $donnees[] = [
                'id_question_evaluation' => $question['id_question_evaluation'],
                'question' => $question['question'],
                'id_type_questionnaire' => (int)$question['id_type_questionnaire'],
                'proposition' => $liste_propositions,
            ];

            $liste_reponses = $this->repository->findListeCorrectionsByQuestionnaire(id_questionnaire: $question['id_questionnaire']);

            // On ajoute les id des propositions
            if ($liste_propositions) {
                foreach ($liste_reponses as $r) {
                    $liste_id_reponses[] = $r->getProposition()->getId();
                }
            }
        }

        // On récupère l'évaluation
        $evaluation = $this->repository->findEvaluation(id: $id);
        return $this->render(view: 'question_evaluation/copie.html.twig', parameters: [
            'evaluation' => $evaluation,
            'data' => $donnees,
            'id_type_questionnaire' => $this->type_questionnaire,
            'liste_id_reponses' => $liste_id_reponses,
            'liste_questionnaires' => $liste_questionnaires,
        ]);
    }

    #[Route(path: '/corriger/{id_evaluation}/{id_inscription}', name: self::PREFIX_NAME . "_corriger", methods: ["POST"], requirements: ['id_evaluation' => '[0-9]+', 'id_inscription' => '[0-9]+'])]
    public function corriger(Request $request, int $id_evaluation, int $id_inscription, CsrfTokenManagerInterface $csrfTokenManagerInterface): Response
    {
        if (!$this->isCsrfTokenValid("_auth$id_evaluation", $csrfTokenManagerInterface->getToken("_auth$id_evaluation")->getValue())) {
            $this->redirectToRoute(route: 'app_evaluation_correction');
        }

        // Les variables
        $liste_propositions = [];
        $donnees = [];
        $liste_id_reponses = [];
        $id_reponses = [];
        $liste_questionnaires = [];
        $liste_reponses = [];
        $cpt = 0;

        // La liste des QuestionnaireEvaluation
        $questionnaireEvaluation = $this->repository->findListeQuestionnaires(id_evaluation: $id_evaluation);

        // On récupère la liste des propositions par questionnaire
        foreach ($questionnaireEvaluation as $question) {
            $liste_propositions = $this->repository->getListePropositions(id_questionnaire: $question['id_questionnaire']);
            $donnees[$cpt] = [
                'id_question_evaluation' => $question['id_question_evaluation'],
                'question' => $question['question'],
                'id_type_questionnaire' => (int)$question['id_type_questionnaire'],
                'proposition' => $liste_propositions,
            ];

            $liste_reponses = $this->repository->findListeReponsesByQuestionnaireByInscription(id_evaluation: $id_evaluation, id_questionnaire: $question['id_questionnaire'], id_inscription: $id_inscription);
            $id_reponses[] = ($liste_reponses[0])->getId();

            if ((int)$question['id_type_questionnaire'] == $this->type_questionnaire_fichier) {
                $liste_fichier = [];

                $liste = $this->repository->getListeFichierReponseByReponse(id_reponse: ($liste_reponses[0])->getId());

                foreach ($liste as $fichier) {
                    $liste_fichier[] = Utilitaire::telecharger_fichier(path: $fichier->getId(), url: "question-evaluation", texte: $fichier->getFichier(), taille: "h4");
                }

                $donnees[$cpt]['fichier'] = $liste_fichier;
            }            

            // On ajoute les id des propositions
            if ($liste_propositions) {
                foreach ($liste_reponses as $r) {
                    $liste_id_reponses[] = $r->getProposition()->getId();
                }
            } else {
                $liste_questionnaires['question'][] = $question['question'];
                $liste_questionnaires['reponse'][] = ($liste_reponses[0])->getContenu();
            }
            $cpt++;
        }

        // On récupère l'évaluation
        $evaluation = $this->repository->findEvaluation(id: $id_evaluation);
        return $this->render(view: 'question_evaluation/corriger.html.twig', parameters: [
            'evaluation' => $evaluation,
            'data' => $donnees,
            'id_type_questionnaire' => $this->type_questionnaire,
            'id_type_questionnaire_fichier' => $this->type_questionnaire_fichier,
            'liste_id_reponses' => $liste_id_reponses,
            'liste_questionnaires' => $liste_questionnaires,
            'id_reponses' => $id_reponses,
        ]);
    }

    #[Route(path: '/note', name: self::PREFIX_NAME . "_note", methods: ["POST"])]
    public function note(Request $request): Response
    {
        // Les variables
        $data = $request->request->all();
        $nb_question = (int)($request->request->get(key: 'nb_question'));

        for ($i = 0; $i < $nb_question; $i++) {
            if (!empty($data['note' . $i]) and !empty($data['ide' . $i])) {
                $reponse = $this->repository->findReponse(id_reponse: $data['ide' . $i]);
                $reponse->setNote(note: $data['note' . $i]);
                $this->em->flush();
            }
        }

        $path = '/evaluation/correction'; // Path de la redirection

        return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $path]);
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
        $objet = $this->repository->getFichierReponseById(id_fichier_reponse: $id);
        return $this->file(file: $objet->getPathFichier());
    }
}

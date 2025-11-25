<?php

namespace App\Controller;

use App\Entity\Affectation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Classe;
use App\Entity\CoursClasse;
use App\Entity\Cycle;
use App\Entity\Inscription;
use App\Entity\Professeur;
use App\Entity\User;

#[IsGranted(attribute: 'IS_AUTHENTICATED')]
final class TableaudebordController extends AbstractController
{
    #[Route(path: '/tableaudebord', name: 'app_tableaudebord')]
    public function index(EntityManagerInterface $em): Response
    {
        // Les variables  
        $type_user = $this->nom_classe(classe: $this->getUser()::class);
        $parametres = [];
        $view = 'tableaudebord/' . $type_user . '.html.twig';

        switch ($type_user) {
            case 'superviseur':
                // On récupère la liste des classes avec leur effectif -----------------
                $classes = $this->liste_classe(em: $em);
                //----------------------------------------------------------------------

                // On récupère la liste des enseignants avec leur disciplines ----------
                $professeurs = $this->liste_enseignant(em: $em);
                //----------------------------------------------------------------------

                // On récupère le total des inscrits par cycle ------------------------       
                $inscriptions = $this->liste_inscription(em: $em);
                //---------------------------------------------------------------------

                $parametres = [
                    'classes' => $classes,
                    'professeurs' => $professeurs,
                    'inscriptions' => $inscriptions,
                ];

                break;
            case 'professeur':
                // On récupère le prodil du professseur ------------------------       
                $profil = $this->profil_professeur(user: $this->getUser());
                //--------------------------------------------------------------

                // On récupère la liste des enseignants avec leur discipline
                $classes = $this->liste_classe_enseignant(em: $em, user: $this->getUser());
                //--------------------------------------------------------

                $parametres = [
                    'profil' => $profil,
                    'classes' => $classes,
                ];
                break;
            case 'eleve':
                // On récupère le prodil de l'élève ------------------------       
                $profil = $this->profil_eleve(user: $this->getUser(), em: $em);
                //--------------------------------------------------------------

                // On récupère la liste des enseignants avec leur discipline
                $professeurs = $this->liste_enseignant_classe(em: $em, user: $this->getUser());
                //--------------------------------------------------------

                $parametres = [
                    'profil' => $profil,
                    'professeurs' => $professeurs,
                ];
                break;
        }

        return $this->render(view: $view, parameters: $parametres);
    }

    private function nom_classe(string $classe): string
    {
        return strtolower(string: (explode(separator: "\\", string: $classe))[2]);
    }

    private function liste_classe(EntityManagerInterface $em): array
    {
        // Les variables
        $classes = [];
        $cpt = 0;

        // On récupère la liste des classes avec leur effectif -----------------
        $classe_repo = $em->getRepository(className: Classe::class);
        $liste_classe = $classe_repo->findAll();
        $inscription_repo = $em->getRepository(className: Inscription::class);
        foreach ($liste_classe as $classe) {
            $classes[$cpt]['classe'] = $classe->getDescription();
            $classes[$cpt]['etudiant'] = $inscription_repo->getNombreEtudiant(id_classe: $classe->getId());
            $cpt++;
        }
        //---------------------------------------------------------------------------

        return $classes;
    }

    private function liste_enseignant(EntityManagerInterface $em): array
    {
        // Les variables        
        $professeurs = [];

        // On récupère la liste des enseignants avec leur disciplines ------------------
        $liste_enseignants = $em->getRepository(className: Professeur::class)->findBy(criteria: [], orderBy: ['nom' => 'ASC', 'prenoms' => 'ASC']);
        $affectation_repo = $em->getRepository(className: Affectation::class);
        $coursClasse_repo = $em->getRepository(className: CoursClasse::class);
        $classe_repo = $em->getRepository(className: Classe::class);
        $cpt = 0;

        foreach ($liste_enseignants as $enseignant) {
            $professeurs[$cpt]['professeur'] = $enseignant->getNomComplet();
            $classe_enseignant = $affectation_repo->findAffectationByProfesseur($enseignant->getId());
            $i = 0;

            foreach ($classe_enseignant as $classe_ens) {
                $professeurs[$cpt]['classe'][$i] = $classe_repo->findOneBy(criteria: ['id' => $classe_ens['classe']])->getDescription();
                $liste_disciplines = $coursClasse_repo->getListeDisciplines($enseignant->getId(), $classe_ens['classe']);

                foreach ($liste_disciplines as $discipline) {
                    $professeurs[$cpt]['discipline'][$i][] = $discipline['libelle'];
                }
                $i++;
            }
            $cpt++;
        }
        //-------------------------------------------------------------------------------------------------

        return $professeurs;
    }

    private function liste_inscription(EntityManagerInterface $em): array
    {
        // On récupère le total des inscrits par cycle -------------------------------------
        $cycle_repo = $em->getRepository(className: Cycle::class);
        $liste_cycle = $cycle_repo->findAll();
        $inscription_repo = $em->getRepository(className: Inscription::class);
        $inscriptions = [];

        foreach ($liste_cycle as $cycle) {
            $cycles = $inscription_repo->getTotalInscriptionByCycle(id_cycle: $cycle->getId());
            foreach ($cycles as $c) {
                $inscriptions[$cycle->getLibelle()][$c['genre']] = $c['total'];
            }
        }
        //------------------------------------------------------------------------------------------------

        return $inscriptions;
    }

    private function profil_eleve(User $user, EntityManagerInterface $em): array
    {
        $inscription_repo = $em->getRepository(className: Inscription::class);
        $inscrit = $inscription_repo->getInscription($user->getId());
        // On récupère le total des inscrits par cycle -------------------------------------
        $profil = [
            'nomComplet' => $user->getNomComplet(),
            'matricule' => $user->getMatricule(),
            'email' => $user->getEmail(),
            'contact' => $user->getContact(),
            'classe' => $inscrit->getClasse()->getDescription(),
        ];
        //----------------------------------------------------------------------------------

        return $profil;
    }

    private function profil_professeur(User $user): array
    {
        // On récupère le total des inscrits par cycle -------------------------------------
        $profil = [
            'nomComplet' => $user->getCivilite()->getAbreviation() . ' ' . $user->getNomComplet(),
            'matricule' => $user->getMatricule(),
            'email' => $user->getEmail(),
            'contact' => $user->getContact(),
        ];
        //----------------------------------------------------------------------------------

        return $profil;
    }

    private function liste_enseignant_classe(EntityManagerInterface $em, User $user): array
    {
        // Les variables        
        $professeurs = [];
        $inscription_repo = $em->getRepository(className: Inscription::class);
        $inscrit = $inscription_repo->getInscription($user->getId());
        $id_classe = $inscrit->getClasse()->getId();

        // On récupère la liste des enseignants avec leur disciplines ------------------
        $affectation_repo = $em->getRepository(className: Affectation::class);
        $liste_enseignants = $affectation_repo->findBy(criteria: ['classe' => $id_classe]);
        $coursClasse_repo = $em->getRepository(className: CoursClasse::class);
        $cpt = 0;
        //dd($id_classe, $liste_enseignants);
        foreach ($liste_enseignants as $enseignant) {
            $professeurs[$cpt]['professeur'] = $enseignant->getProfesseur()->getNomComplet();
            $liste_disciplines = $coursClasse_repo->getListeDisciplines($enseignant->getProfesseur()->getId(), $id_classe);

            foreach ($liste_disciplines as $discipline) {
                $professeurs[$cpt]['discipline'][] = $discipline['libelle'];
            }
            $cpt++;
        }
        //-------------------------------------------------------------------------------------------------

        return $professeurs;
    }

    private function liste_classe_enseignant(EntityManagerInterface $em, User $user): array
    {
        // Les variables        
        $classes = [];

        // On récupère la liste des enseignants avec leur disciplines ------------------
        $affectation_repo = $em->getRepository(className: Affectation::class);
        $coursClasse_repo = $em->getRepository(className: CoursClasse::class);
        $classe_repo = $em->getRepository(className: Classe::class);
        $cpt = 0;

        $classe_enseignant = $affectation_repo->findAffectationByProfesseur($user->getId());

        foreach ($classe_enseignant as $classe_ens) {
            $classes[$cpt]['classe'] = $classe_repo->findOneBy(criteria: ['id' => $classe_ens['classe']])->getDescription();
            $liste_disciplines = $coursClasse_repo->getListeDisciplines($user->getId(), $classe_ens['classe']);

            foreach ($liste_disciplines as $discipline) {
                $classes[$cpt]['discipline'][] = $discipline['libelle'];
            }
            $cpt++;
        }
        //-------------------------------------------------------------------------------------------------

        return $classes;
    }
}

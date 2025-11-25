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

#[IsGranted(attribute: 'IS_AUTHENTICATED')]
final class TableaudebordController extends AbstractController
{
    #[Route(path: '/tableaudebord', name: 'app_tableaudebord')]
    public function index(EntityManagerInterface $em): Response
    {
        // Les variables
        $classes = [];
        $professeurs = [];
        $cpt = 0;
        $view = 'tableaudebord/' . $this->nom_classe(classe: $this->getUser()::class) . '.html.twig';

        // On récupère la liste des classes avec leur effectif -----------------
        $classe_repo = $em->getRepository(className: Classe::class);
        $liste_classe = $classe_repo->findAll();
        $inscription_repo = $em->getRepository(className: Inscription::class);

        foreach($liste_classe as $classe)
        {
            $classes[$cpt]['classe'] = $classe->getDescription();
            $classes[$cpt]['etudiant'] = $inscription_repo->getNombreEtudiant(id_classe: $classe->getId());
            $cpt++;
        }
        //---------------------------------------------------------------------------

        // On récupère la liste des enseignants avec leur disciplines ------------------
        $liste_enseignants = $em->getRepository(className: Professeur::class)->findBy(criteria: [], orderBy:['nom' => 'ASC', 'prenoms' => 'ASC']);
        $affectation_repo = $em->getRepository(className: Affectation::class);
        $coursClasse_repo = $em->getRepository(className: CoursClasse::class);
        $cpt = 0;        

        foreach($liste_enseignants as $enseignant)
        {
            $professeurs[$cpt]['professeur'] = $enseignant->getNomComplet();
            $classe_enseignant = $affectation_repo->findAffectationByProfesseur($enseignant->getId());
            $i = 0;

            foreach($classe_enseignant as $classe_ens)
            {
                $professeurs[$cpt]['classe'][$i] = $classe_repo->findOneBy(criteria: ['id' => $classe_ens['classe']])->getDescription();
                $liste_disciplines = $coursClasse_repo->getListeDisciplines($enseignant->getId(), $classe_ens['classe']);
                
                foreach($liste_disciplines as $discipline)
                {
                    $professeurs[$cpt]['discipline'][$i][] = $discipline['libelle'];
                }
                $i++;
            }
            $cpt++;
        }
        //-------------------------------------------------------------------------------------------------

        // On récupère le total des inscrits par cycle -------------------------------------
        $cycle_repo = $em->getRepository(className: Cycle::class);
        $liste_cycle = $cycle_repo->findAll();
        $inscriptions = [];

        foreach($liste_cycle as $cycle)
        {
            $cycles = $inscription_repo->getTotalInscriptionByCycle(id_cycle: $cycle->getId());
            foreach($cycles as $c)
            {
                $inscriptions[$cycle->getLibelle()][$c['genre']] = $c['total'];
            }
        }
        //------------------------------------------------------------------------------------------------


        return $this->render(view: $view, parameters: [
            'classes' => $classes,
            'professeurs' => $professeurs,
            'inscriptions' => $inscriptions,
        ]);
    }

    private function nom_classe(string $classe) : string
    {
        return strtolower(string: (explode(separator: "\\",string: $classe))[2]);
    }
}

<?php

namespace App\Repository;

use App\Entity\Classe;
use App\Entity\CoursClasse;
use App\Entity\Inscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementCoursClasse;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * @extends ServiceEntityRepository<CoursClasse>
 */
class CoursClasseRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, CoursClasse::class);
    }

    public function new(): CoursClasse
    {
        return new CoursClasse;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null,
        ?FormInterface $form = null,
        ?ServiceEntityRepository $repository = null
    ): void {
        $objet = new TraitementCoursClasse(em: $em, form: $form, repository: $repository);
        $this->setTraitement(traitement: $objet);
    }

    /**
     * @return CoursClasse[] Returns an array of CoursClasse objects
     */
    public function findAllByUser(int $id_user): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.cours', 'x')
            ->leftJoin('x.professeur', 'p')
            ->andWhere('p.id = :id_user')
            ->setParameter('id_user', $id_user)
            ->orderBy('c.id', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }


    /**
     * findAllCours permet d'obtenir la liste des cours par classe
     * @param int $id_classe le paramètre qui est l'id de la classe à rechercher
     * @return array la liste des cours
     */
    public function findAllCours(int $id_classe): array
    {
        return $this->createQueryBuilder('x')
            ->select(['c.id, c.titre, c.fichier, p.id'])
            ->leftJoin('x.cours', 'c')
            ->leftJoin('c.professeur', 'p')
            ->andWhere('x.classe = :id_classe')
            ->setParameter('id_classe', $id_classe)
            ->orderBy('c.titre', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getListeDisciplineFiliereParProfesseur(int $id_professeur): array
    {
        $this->setRepository(repository: new DisciplineFiliereProfesseurRepository(registry: $this->registry));
        return $this->getRepository()->getListeDisciplineFiliere(id_professeur: $id_professeur);
    }

    public function getListeDisciplines(int $id_user, int $id_classe) : array
    {
        $ListeDFP = $this->getListeDisciplineFiliereParProfesseur(id_professeur: $id_user);
        $classe = $this->getClasse(id_classe: $id_classe);
        $ListeDFF = $this->getListeDisciplineFiliereParFiliere(id_filiere_annee_courante: $classe->getFiliere()->getId());

        $liste_id_DFP = [];
        foreach($ListeDFP as $d){
            $liste_id_DFP[] = $d->getDisciplineFiliere()->getId();
        }

        $liste_id_DFF = [];
        foreach($ListeDFF as $d){
            $liste_id_DFF[] = $d->getId();
        }

        // On récupère les disciplines du professeur concernant la classe
        $liste_disciplines = [];
        $cpt = 0;
        foreach($liste_id_DFP as $id_DFP){
            foreach($liste_id_DFF as $key => $id_PFF){
                if($id_DFP == $id_PFF){
                    $liste_disciplines[$cpt]['id'] = ($ListeDFF[$key])->getId();
                    $liste_disciplines[$cpt]['libelle'] = ($ListeDFF[$key])->getDiscipline()->getNom();
                    $cpt++;
                }
            }   
        }

        return $liste_disciplines;
    }

    // Override de la function du trait TraitementTraitSelect
    public function actionSelect(string $label, mixed $mixe = null) : JsonResponse
    {
        $objet = $this->getListeDisciplines(id_user: $mixe[0], id_classe: $mixe[1]);
        
        if(!empty($objet))
        {
            return $this->actionSelectSucces(objet: $objet, label: $label);
        }else{
            return $this->actionSelectEchec(label: $label);
        } 
    }

    public function getListeDisciplineFiliereParFiliere(int $id_filiere_annee_courante): array
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->getListeDisciplineFiliere(id_filiere_annee_courante: $id_filiere_annee_courante);
    }

    public function getClasse(int $id_classe): ?Classe
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(['id' => $id_classe]);
    }

    public function findInscription(int $id_user): ?Inscription
    {
        $this->setRepository(repository: new EvaluationRepository(registry: $this->registry));
        return $this->getRepository()->findInscription(id_eleve: $id_user);
    }
}

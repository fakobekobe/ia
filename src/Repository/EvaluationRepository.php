<?php

namespace App\Repository;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\DisciplineFiliere;
use App\Entity\Evaluation;
use App\Entity\FiliereAnneeCourante;
use App\Entity\PeriodeAcademique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementEvaluation;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Evaluation>
 */
class EvaluationRepository extends ServiceEntityRepository
{
    use TraitementTrait;    
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, Evaluation::class);
    }

    public function new() : Evaluation
    {
        return new Evaluation;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementEvaluation(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    public function findSelect(int $id) : DisciplineFiliere
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getListeDisciplines(int $id_filiere) : array
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_filiere);
    }

    public function getListePeriodes(int $id_cycle) : array
    {
        $this->setRepository(repository: new PeriodeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_cycle);
    }

    public function getListeFilieres(int $id_cycle) : array
    {
        $this->setRepository(repository: new FiliereAnneeCouranteRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_cycle);
    }

    public function getListeClasses(int $id_filiere) : array
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_filiere);
    }

    public function findSelectPeriodeAcademique(int $id) : PeriodeAcademique
    {
        $this->setRepository(repository: new PeriodeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    
    public function findSelectClasse(int $id) : Classe
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    
    public function findSelectFiliere(int $id) : FiliereAnneeCourante
    {
        $this->setRepository(repository: new FiliereAnneeCouranteRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    public function findAnneeAcademique() : AnneeAcademique
    {   
        $id = 1; // Récupérer l'id de l'année courante et le remplacer
        $this->setRepository(repository: new AnneeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    //    /**
    //     * @return DisciplineFiliereProfesseur[] Returns an array of DisciplineFiliereProfesseur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('d.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?DisciplineFiliereProfesseur
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

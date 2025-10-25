<?php

namespace App\Repository;

use App\Entity\DisciplineFiliere;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementDisciplineFiliere;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<DisciplineFiliere>
 */
class DisciplineFiliereRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DisciplineFiliere::class);
    }

    public function new() : DisciplineFiliere
    {
        return new DisciplineFiliere;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementDisciplineFiliere(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    /**
    * findDisciplineByFiliere permet de récupérer la liste des DisciplineFiliere selon l'ID de la FiliereAnneeScolaire
    * @var $id_filiere est l'ID de la FiliereAnneeScolaire à rechercher
    * @return DisciplineFiliere[] Un tableau de DisciplineFiliere
    */

    public function findDisciplineByFiliere(int $id_filiere) : array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', 'd.nom as libelle'])
            ->leftJoin('x.discipline', 'd')
            ->leftJoin('x.filiere', 'f')
            ->andWhere('x.filiere = :id_filiere')
            ->setParameter( 'id_filiere',  $id_filiere)
            ->orderBy(sort: 'x.discipline', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;

    }

    //    /**
    //     * @return DisciplineFiliere[] Returns an array of DisciplineFiliere objects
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

    //    public function findOneBySomeField($value): ?DisciplineFiliere
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

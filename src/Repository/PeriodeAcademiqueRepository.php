<?php

namespace App\Repository;

use App\Entity\PeriodeAcademique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementPeriodeAcademique;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<PeriodeAcademique>
 */
class PeriodeAcademiqueRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PeriodeAcademique::class);
    }

    public function new() : PeriodeAcademique
    {
        return new PeriodeAcademique;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementPeriodeAcademique(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    /**
    * findPeriodeByCycle permet de récupérer la liste des PeriodeAcademique selon l'ID du Cycle
    * @var $id_cycle est l'ID du cycle à rechercher
    * @return PeriodeAcademique[] Un tableau de PeriodeAcademique
    */

    public function findOptionsById(int $id) : array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', 'p.libelle'])
            ->leftJoin('x.periode', 'p')
            ->andWhere('x.cycle = :id')
            ->setParameter( 'id',  $id)
            ->orderBy(sort: 'p.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;

    }

    //    /**
    //     * @return PeriodeAcademique[] Returns an array of PeriodeAcademique objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PeriodeAcademique
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

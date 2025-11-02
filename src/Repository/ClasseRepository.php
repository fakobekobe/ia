<?php

namespace App\Repository;

use App\Entity\Classe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementClasse;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Classe>
 */
class ClasseRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Classe::class);
    }

    public function new() : Classe
    {
        return new Classe;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementClasse(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

   /**
    * findOptionsById permet de récupérer la liste des Classes selon l'ID du FiliereAnneeCourante
    * @var $id est l'ID du FiliereAnneeCourante à rechercher
    * @return Classe[] Un tableau de Classe
    */

    public function findOptionsById(int $id) : array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', "CONCAT(c.libelle, ' en ', n.libelle, ' option ', o.libelle, ' ', a.libelle, ' ', r.libelle) as libelle"]) 
            ->leftJoin('x.filiere', 'f')
            ->leftJoin('x.ordre', 'r')
            ->leftJoin('f.anneecourante', 'a')
            ->leftJoin('f.filiere', 'fi')
            ->leftJoin('fi.cycle', 'c')
            ->leftJoin('fi.niveau', 'n')
            ->leftJoin('fi.options', 'o')
            ->andWhere('x.filiere = :id')
            ->setParameter( 'id',  $id)
            ->orderBy(sort: 'f.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    //    /**
    //     * @return Classe[] Returns an array of Classe objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Classe
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

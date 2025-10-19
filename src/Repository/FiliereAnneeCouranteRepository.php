<?php

namespace App\Repository;

use App\Entity\FiliereAnneeCourante;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementFiliereAnneeCourante;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<FiliereAnneeCourante>
 */
class FiliereAnneeCouranteRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FiliereAnneeCourante::class);
    }

    public function new() : FiliereAnneeCourante
    {
        return new FiliereAnneeCourante;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementFiliereAnneeCourante(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    //    /**
    //     * @return FiliereAnneeCourante[] Returns an array of FiliereAnneeCourante objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?FiliereAnneeCourante
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

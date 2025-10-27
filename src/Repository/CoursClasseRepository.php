<?php

namespace App\Repository;

use App\Entity\CoursClasse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementCoursClasse;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<CoursClasse>
 */
class CoursClasseRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CoursClasse::class);
    }

    public function new() : CoursClasse
    {
        return new CoursClasse;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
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

    //    public function findOneBySomeField($value): ?CoursClasse
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

<?php

namespace App\Repository;

use App\Entity\FichierQuestionnaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FichierQuestionnaire>
 */
class FichierQuestionnaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FichierQuestionnaire::class);
    }

    public function new(): FichierQuestionnaire
    {
        return new FichierQuestionnaire;
    }

    public function getListeFichierQuestionnaireByQuestionnaire(int $id_questionnaire): array
    {
        return $this->findBy(criteria: ['questionnaire' => $id_questionnaire]);
    }

    //    /**
    //     * @return FichierQuestionnaire[] Returns an array of FichierQuestionnaire objects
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

    //    public function findOneBySomeField($value): ?FichierQuestionnaire
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

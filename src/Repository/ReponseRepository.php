<?php

namespace App\Repository;

use App\Entity\Reponse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Reponse>
 */
class ReponseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reponse::class);
    }

    public function findListeReponsesByEvaluationByInscription(int $id_evaluation, int $id_inscription): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->leftJoin('x.questionnaireEvaluation', 'q')
            ->andWhere('q.evaluation = :id_evaluation AND x.inscription = :id_inscription')
            ->setParameters(parameters: new ArrayCollection([
                new Parameter(name: 'id_evaluation', value: $id_evaluation),
                new Parameter(name: 'id_inscription', value: $id_inscription),
            ]))
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findListeReponsesByQuestionnaireByInscription(int $id_questionnaire, int $id_inscription): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->leftJoin('x.questionnaireEvaluation', 'q')
            ->andWhere('q.questionnaire = :id_questionnaire AND x.inscription = :id_inscription')
            ->setParameters(parameters: new ArrayCollection([
                new Parameter(name: 'id_questionnaire', value: $id_questionnaire),
                new Parameter(name: 'id_inscription', value: $id_inscription),
            ]))
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

}

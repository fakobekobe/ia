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

    public function findListeReponsesByQuestionnaireByInscription(int $id_evaluation, int $id_questionnaire, int $id_inscription): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->leftJoin('x.questionnaireEvaluation', 'q')
            ->andWhere('q.questionnaire = :id_questionnaire AND q.evaluation = :id_evaluation AND x.inscription = :id_inscription')
            ->setParameters(parameters: new ArrayCollection([
                new Parameter(name: 'id_questionnaire', value: $id_questionnaire),
                new Parameter(name: 'id_evaluation', value: $id_evaluation),
                new Parameter(name: 'id_inscription', value: $id_inscription),
            ]))
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
    
    public function findEvaluationEleve(int $id_evaluation): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['DISTINCT(ev.id) as id_evaluation', 'i.id as id_inscription', 'e.matricule', "CONCAT(e.nom, ' ' ,e.prenoms) as nomComplet"])
            ->leftJoin('x.questionnaireEvaluation', 'q')
            ->leftJoin('q.evaluation', 'ev')
            ->leftJoin('x.inscription', 'i')
            ->leftJoin('i.eleve', 'e')
            ->andWhere('ev.id = :id_evaluation')
            ->setParameter(key: 'id_evaluation', value: $id_evaluation)
            ->orderBy(sort: 'e.nom', order: 'ASC')
            //->orderBy(sort: 'e.prenoms', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findSommeNoteByEvaluationInscription(int $id_evaluation, int $id_inscription): float
    {
        $retour = $this->createQueryBuilder(alias: 'x')
            ->select(['SUM(x.note) as note'])
            ->leftJoin('x.questionnaireEvaluation', 'q')
            ->andWhere('q.evaluation = :id_evaluation AND x.inscription = :id_inscription')
            ->setParameters(new ArrayCollection([
                new Parameter(name: 'id_evaluation', value: $id_evaluation),
                new Parameter(name: 'id_inscription', value: $id_inscription),
            ]))
            ->getQuery()
            ->getResult()
        ;

        return $retour[0]['note'] ?? 0;
    }

}

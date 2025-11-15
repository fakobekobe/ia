<?php

namespace App\Repository;

use App\Entity\Correction;
use App\Entity\Proposition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementCorrection;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Correction>
 */
class CorrectionRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, Correction::class);
    }

    public function new() : Correction
    {
        return new Correction;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementCorrection(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    public function findPropositionById(int $id) : ?Proposition
    {
        $this->setRepository(repository: new PropositionRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function existePropositionById(int $id) : bool
    {
        return $this->findOneBy(criteria: ['proposition' => $id]) ? true : false;
    }

    public function findListeCorrectionsByQuestionnaire(int $id_questionnaire): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->leftJoin('x.proposition', 'p')
            ->andWhere('p.questionnaire = :id_questionnaire')
            ->setParameter(key: 'id_questionnaire', value: $id_questionnaire)
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

}

<?php

namespace App\Repository;

use App\Entity\Classe;
use App\Entity\Correction;
use App\Entity\PeriodeAcademique;
use App\Entity\Proposition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementCorrection;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * @extends ServiceEntityRepository<Correction>
 */
class CorrectionRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;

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

    public function getClasse(int $id_classe) : ?Classe
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id_classe]);
    }

    /**
    * findOptionsById permet de récupérer la liste des Périodes selon l'ID du Classe
    * @var $id est l'ID de la Classe à rechercher
    * @return PeriodeAcademique[] Un tableau de FiliereAnneeCourante
    */

    public function findOptionsById(int $id) : array
    {
        $this->setRepository(repository: new PeriodeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id);
    }

    public function findEvaluationsByPeriodeClasseAnneeAcademique(array $id) : array
    {
        $this->setRepository(repository: new EvaluationRepository(registry: $this->registry));
        return $this->getRepository()->findEvaluationsByPeriodeClasseAnneeAcademique(id: $id);
    }

    public function actionSelect(string $label, mixed $mixe = null) : JsonResponse
    {
        if(is_array(value: $mixe))
        {
            $objet = $this->findEvaluationsByPeriodeClasseAnneeAcademique(id: $mixe);
        }else{
            $objet = $this->findOptionsById(id: $mixe);
        }

        if(!empty($objet))
        {
            return $this->actionSelectSucces(objet: $objet, label: $label);
        }else{
            return $this->actionSelectEchec(label: $label);
        } 
    }

}

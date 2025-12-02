<?php

namespace App\Repository;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\Inscription;
use App\Entity\DisciplineFiliere;
use App\Entity\Evaluation;
use App\Entity\FiliereAnneeCourante;
use App\Entity\PeriodeAcademique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementEvaluation;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;

/**
 * @extends ServiceEntityRepository<Evaluation>
 */
class EvaluationRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;    
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, Evaluation::class);
    }

    public function new() : Evaluation
    {
        return new Evaluation;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementEvaluation(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    public function findSelect(int $id) : ?DisciplineFiliere
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getListeDisciplines(int $id_filiere) : array
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_filiere);
    }

    public function getListePeriodes(int $id_cycle) : array
    {
        $this->setRepository(repository: new PeriodeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_cycle);
    }

    public function getListeFilieres(int $id_cycle) : array
    {
        $this->setRepository(repository: new FiliereAnneeCouranteRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_cycle);
    }

    public function getListeClasses(int $id_filiere) : array
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_filiere);
    }

    public function findSelectPeriodeAcademique(int $id) : ?PeriodeAcademique
    {
        $this->setRepository(repository: new PeriodeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    
    public function findSelectClasse(int $id) : ?Classe
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    
    public function findSelectFiliere(int $id) : ?FiliereAnneeCourante
    {
        $this->setRepository(repository: new FiliereAnneeCouranteRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }
    
    public function findAnneeAcademique() : ?AnneeAcademique
    {   
        $this->setRepository(repository: new ConfigurationRepository(registry: $this->registry));
        $id = $this->getRepository()->getIdAnneeCourante(); // Récupérer l'id de l'année courante
        $this->setRepository(repository: new AnneeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getIdTypeQuestionnaire() : int
    {   
        $this->setRepository(repository: new ConfigurationRepository(registry: $this->registry));
        return $this->getRepository()->getIdTypeQuestionnaire();
    }

    public function getIdTypeQuestionnaireFichier() : int
    {   
        $this->setRepository(repository: new ConfigurationRepository(registry: $this->registry));
        return $this->getRepository()->getIdTypeQuestionnaireFichier();
    }

    public function findOptionsById(array $id) : array
    {
        $anneeCourante = $this->findAnneeAcademique();

        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', "CONCAT('Du ', DATE_FORMAT(x.date, '%d/%m/%Y'), ' au ', DATE_FORMAT(x.dateFin, '%d/%m/%Y'),' - Durée : ', x.duree, ' minutes - Barème : /', x.bareme) as libelle"])
            ->andWhere('x.typeevaluation = :id_typeevaluation AND x.disciplinefiliere = :id_disciplinefiliere AND x.periodeacademique = :id_periodeacademique AND x.classe = :id_classe AND x.anneeacademique = :id_anneecourante')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_typeevaluation', value: $id[0]),
                new Parameter(name: 'id_disciplinefiliere', value: $id[1]),
                new Parameter(name: 'id_periodeacademique', value: $id[2]),
                new Parameter(name: 'id_classe', value: $id[3]),
                new Parameter(name: 'id_anneecourante', value: $anneeCourante),
            ]))
            ->orderBy(sort: 'x.date', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findEvaluationsByPeriodeClasseAnneeAcademique(array $id) : array
    {
        $anneeCourante = $this->findAnneeAcademique();

        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', "CONCAT('Du ', DATE_FORMAT(x.date, '%d/%m/%Y'), ' au ', DATE_FORMAT(x.dateFin, '%d/%m/%Y'),' - Durée : ', x.duree, ' minutes - Barème : /', x.bareme) as libelle"])
            ->andWhere('x.periodeacademique = :id_periodeacademique AND x.classe = :id_classe AND x.anneeacademique = :id_anneecourante')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_periodeacademique', value: $id[0]),
                new Parameter(name: 'id_classe', value: $id[1]),
                new Parameter(name: 'id_anneecourante', value: $anneeCourante),
            ]))
            ->orderBy(sort: 'x.date', order: 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findInscription(int $id_eleve) : ?Inscription
    {
        $this->setRepository(repository: new InscriptionRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['eleve' => $id_eleve, 'anneeAcademique' => $this->findAnneeAcademique()->getId()]);
    }
    
    public function findListeReponsesByEvaluationByInscription(int $id_evaluation, int $id_inscription): array
    {
        $this->setRepository(repository: new ReponseRepository(registry: $this->registry));
        return $this->getRepository()->findListeReponsesByEvaluationByInscription(id_evaluation: $id_evaluation, id_inscription: $id_inscription);
    }

    public function getQuestionnaires(int $id_evaluation): array
    {
        $this->setRepository(repository: new QuestionEvaluationRepository(registry: $this->registry));
        return $this->getRepository()->getQuestionnaires(id_evaluation: $id_evaluation);
    }

    public function findListeReponsesByQuestionnaireByInscription(int $id_evaluation, int $id_questionnaire, int $id_inscription): array
    {
        $this->setRepository(repository: new ReponseRepository(registry: $this->registry));
        return $this->getRepository()->findListeReponsesByQuestionnaireByInscription(id_evaluation: $id_evaluation, id_questionnaire: $id_questionnaire, id_inscription: $id_inscription);
    }

    public function findListeCorrectionsByQuestionnaire(int $id_questionnaire): array
    {
        $this->setRepository(repository: new CorrectionRepository(registry: $this->registry));
        return $this->getRepository()->findListeCorrectionsByQuestionnaire(id_questionnaire: $id_questionnaire);
    }
    
    public function findEvaluationEleve(int $id): array
    {
        $this->setRepository(repository: new ReponseRepository(registry: $this->registry));
        return $this->getRepository()->findEvaluationEleve(id_evaluation: $id);
    }
    
    public function findSommeNoteByEvaluationInscription(int $id_evaluation, int $id_inscription): float
    {
        $this->setRepository(repository: new ReponseRepository(registry: $this->registry));
        return $this->getRepository()->findSommeNoteByEvaluationInscription(id_evaluation: $id_evaluation, id_inscription: $id_inscription);
    }
}

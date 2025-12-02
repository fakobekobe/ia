<?php

namespace App\Repository;

use App\Entity\QuestionEvaluation;
use App\Entity\Evaluation;
use App\Entity\Questionnaire;
use App\Entity\Ordre;
use App\Entity\Inscription;
use App\Entity\Reponse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\DisciplineFiliere;
use App\Entity\FichierReponse;
use App\Entity\FiliereAnneeCourante;
use App\Entity\PeriodeAcademique;
use App\Entity\Proposition;
use App\Traitement\Model\TraitementQuestionEvaluation;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<QuestionEvaluation>
 */
class QuestionEvaluationRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, QuestionEvaluation::class);
    }

    public function new() : QuestionEvaluation
    {
        return new QuestionEvaluation;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementQuestionEvaluation(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    public function findSelect(int $id) : DisciplineFiliere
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

    public function getListeEvaluations(array $id) : array
    {
        $this->setRepository(repository: new EvaluationRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id);
    }

    public function getListeQuestionnaires(int $id) : array
    {
        $this->setRepository(repository: new QuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id);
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
        $this->setRepository(repository: new EvaluationRepository(registry: $this->registry));
        return $this->getRepository()->findAnneeAcademique();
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

    public function findEvaluation(int $id) : ?Evaluation
    {   
        $this->setRepository(repository: new EvaluationRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function findQuestionnaire(int $id) : ?Questionnaire
    {   
        $this->setRepository(repository: new QuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getListeFichierQuestionnaireByQuestionnaire(int $id_questionnaire): array
    {   
        $this->setRepository(repository: new QuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->getListeFichierQuestionnaireByQuestionnaire(id_questionnaire: $id_questionnaire);
    }

    public function findOrdre(int $id) : ?Ordre
    {   
        $this->setRepository(repository: new OrdreRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function existeEvaluationOrdre(int $id_evaluation, int $id_ordre) : ?int
    {
        $objet = $this->findOneBy(criteria: ['evaluation' => $id_evaluation, 'ordre' => $id_ordre]) ;
        
        return $objet ? $objet->getId() : null;
    }

    public function existeEvaluationQuestionnaire(int $id_evaluation, int $id_questionnaire) : ?int
    {
        $objet = $this->findOneBy(criteria: ['evaluation' => $id_evaluation, 'questionnaire' => $id_questionnaire]);
        return $objet ? $objet->getId() : null;
    }

    public function existeQuestionEvaluation(int $id_evaluation, int $id_questionnaire, int $id_ordre) : ?int
    {
        $objet = $this->findOneBy(criteria: ['evaluation' => $id_evaluation, 'questionnaire' => $id_questionnaire, 'ordre' => $id_ordre]);
        return $objet ? $objet->getId() : null;
    }

    public function findListeQuestionnaires(int $id_evaluation): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id as id_question_evaluation','q.id as id_questionnaire','q.question', 't.id as id_type_questionnaire'])
            ->leftJoin('x.questionnaire', 'q')
            ->leftJoin('q.typequestionnaire', 't')
            ->andWhere('x.evaluation = :id_evaluation')
            ->setParameter('id_evaluation', $id_evaluation)
            ->orderBy(sort: 'x.ordre', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getQuestionnaires(int $id_evaluation): array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['q.id as id_questionnaire', 't.id as id_type_questionnaire'])
            ->leftJoin('x.questionnaire', 'q')
            ->leftJoin('q.typequestionnaire', 't')
            ->andWhere('x.evaluation = :id_evaluation')
            ->setParameter('id_evaluation', $id_evaluation)
            ->orderBy(sort: 'q.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getListePropositions(int $id_questionnaire) : array
    {
        $this->setRepository(repository: new PropositionRepository(registry: $this->registry));
        return $this->getRepository()->findBy(criteria: ['questionnaire' => $id_questionnaire]);
    }

    public function getInscription(int $id_user, int $id_annee_academique) : ?Inscription
    {
        $this->setRepository(repository: new InscriptionRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(['eleve' => $id_user, 'anneeAcademique' => $id_annee_academique]);
    }

    public function getProposition(int $id_proposition) : ?Proposition
    {
        $this->setRepository(repository: new PropositionRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(['id' => $id_proposition]);
    }

    public function getNewReponse() : Reponse
    {
        return new Reponse;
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

    public function findReponse(int $id_reponse): ?Reponse
    {
        $this->setRepository(repository: new ReponseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id_reponse]);
    }

    public function fichier_reponse() : FichierReponse
    {
        $this->setRepository(repository: new FichierReponseRepository(registry: $this->registry));
        return $this->getRepository()->new();
    }

    public function getListeFichierReponseByReponse(int $id_reponse): array
    {
        $this->setRepository(repository: new FichierReponseRepository(registry: $this->registry));
        return $this->getRepository()->getListeFichierReponseByReponse(id_reponse: $id_reponse);
    }

    public function getFichierReponseById(int $id_fichier_reponse): ?FichierReponse
    {
        $this->setRepository(repository: new FichierReponseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(['id' => $id_fichier_reponse]);
    }
    
}

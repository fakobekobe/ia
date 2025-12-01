<?php

namespace App\Repository;

use App\Entity\Questionnaire;
use App\Entity\Proposition;
use App\Entity\Correction;
use App\Entity\FichierQuestionnaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Filiere;
use App\Traitement\Model\TraitementQuestionnaire;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;

/**
 * @extends ServiceEntityRepository<Questionnaire>
 */
class QuestionnaireRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, Questionnaire::class);
    }

    public function new() : Questionnaire
    {
        return new Questionnaire;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementQuestionnaire(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    public function proposition() : Proposition
    {
        $this->setRepository(repository: new PropositionRepository(registry: $this->registry));
        return $this->getRepository()->new();
    }

    public function correction() : Correction
    {
        $this->setRepository(repository: new CorrectionRepository(registry: $this->registry));
        return $this->getRepository()->new();
    }

    public function fichier_questionnaire() : FichierQuestionnaire
    {
        $this->setRepository(repository: new FichierQuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->new();
    }

    public function findSelect(int $id) : ?Filiere
    {
        $this->setRepository(repository: new FiliereRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getListeFilieres(int $id_professeur) : array
    {
        $this->setRepository(repository: new DisciplineFiliereProfesseurRepository(registry: $this->registry));
        return $this->getRepository()->findOptionsById(id: $id_professeur);
    }

    protected function getIDFiliere(int $id_discipline_filiere) : int
    {
        $this->setRepository(repository: new DisciplineFiliereRepository(registry: $this->registry));
        return $this->getRepository()->getIDFiliere(id_discipline_filiere: $id_discipline_filiere);
    }

    protected function getIDProfesseur(int $id_discipline_filiere) : int
    {
        $this->setRepository(repository: new DisciplineFiliereProfesseurRepository(registry: $this->registry));
        return $this->getRepository()->getIDProfesseur(id_discipline_filiere: $id_discipline_filiere);
    }

    public function findOptionsById(int $id) : array
    {
        $id_filiere = $this->getIDFiliere(id_discipline_filiere: $id);
        $id_professeur = $this->getIDProfesseur(id_discipline_filiere: $id);

        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', 'x.question as libelle'])
            ->andWhere('x.filiere = :id_filiere AND x.professeur = :id_professeur')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_filiere', value: $id_filiere),
                new Parameter(name: 'id_professeur', value: $id_professeur)
            ]))
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getListeFichierQuestionnaireByQuestionnaire(int $id_questionnaire): array
    {
        $this->setRepository(repository: new FichierQuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->getListeFichierQuestionnaireByQuestionnaire(id_questionnaire: $id_questionnaire);
    }

    public function getFichierQuestionnaireById(int $id_fichier_questionnaire): ?FichierQuestionnaire
    {
        $this->setRepository(repository: new FichierQuestionnaireRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(['id' => $id_fichier_questionnaire]);
    }
}

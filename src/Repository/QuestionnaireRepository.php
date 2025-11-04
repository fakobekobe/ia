<?php

namespace App\Repository;

use App\Entity\Questionnaire;
use App\Entity\Proposition;
use App\Entity\Correction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Filiere;
use App\Entity\FiliereAnneeCourante;
use App\Traitement\Model\TraitementQuestionnaire;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Questionnaire>
 */
class QuestionnaireRepository extends ServiceEntityRepository
{
    use TraitementTrait;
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
}

<?php

namespace App\Repository;

use App\Entity\DisciplineFiliere;
use App\Entity\Filiere;
use App\Entity\DisciplineFiliereProfesseur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementDisciplineFiliereProfesseur;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<DisciplineFiliereProfesseur>
 */
class DisciplineFiliereProfesseurRepository extends ServiceEntityRepository
{
    use TraitementTrait;  
    use TraitementTraitSelect;  
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, DisciplineFiliereProfesseur::class);
    }

    public function new() : DisciplineFiliereProfesseur
    {
        return new DisciplineFiliereProfesseur;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementDisciplineFiliereProfesseur(em: $em, form: $form, repository: $repository); 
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
        return $this->getRepository()->findDisciplineByFiliere(id_filiere: $id_filiere);
    }

    /**
    * findOptionsById permet de récupérer la liste des Filiere selon l'ID de la Professeur
    * @var $id_filiere est l'ID de la FiliereAnneeScolaire à rechercher
    * @return Filiere[] Un tableau de Filiere
    */

    public function findOptionsById(int $id) : array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['f.id', "CONCAT(c.libelle, ' en ', n.libelle, ' option ', o.libelle) as libelle"])
            ->leftJoin('x.disciplineFiliere', 'df')
            ->leftJoin('df.filiere', 'fa')
            ->leftJoin('fa.filiere', 'f')
            ->leftJoin('f.cycle', 'c')
            ->leftJoin('f.niveau', 'n')
            ->leftJoin('f.options', 'o')
            ->andWhere('x.professeur = :id')
            ->setParameter( 'id',  $id)
            ->orderBy(sort: 'f.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;

    }

    public function getIDProfesseur(int $id_discipline_filiere) : int
    {
        $tableau = $this->createQueryBuilder(alias: 'x')
            ->select('p.id')
            ->leftJoin('x.professeur', 'p')
            ->andWhere('x.disciplineFiliere = :id')
            ->setParameter( 'id',  $id_discipline_filiere)
            ->getQuery()
            ->getOneOrNullResult()
        ;

        return $tableau ? $tableau['id'] : 0;
    }

    public function getListeDisciplineFiliere(int $id_professeur) : array
    {
        return $this->findBy(criteria: ['professeur' => $id_professeur]);
    }

}

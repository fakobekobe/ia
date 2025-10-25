<?php

namespace App\Repository;

use App\Entity\DisciplineFiliere;
use App\Entity\DisciplineFiliereProfesseur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementDisciplineFiliereProfesseur;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<DisciplineFiliereProfesseur>
 */
class DisciplineFiliereProfesseurRepository extends ServiceEntityRepository
{
    use TraitementTrait;    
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

    //    /**
    //     * @return DisciplineFiliereProfesseur[] Returns an array of DisciplineFiliereProfesseur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('d.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?DisciplineFiliereProfesseur
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

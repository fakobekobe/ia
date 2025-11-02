<?php

namespace App\Repository;

use App\Entity\FiliereAnneeCourante;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementFiliereAnneeCourante;
use App\Trait\TraitementTrait;
use App\Trait\TraitementTraitSelect;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<FiliereAnneeCourante>
 */
class FiliereAnneeCouranteRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    use TraitementTraitSelect;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FiliereAnneeCourante::class);
    }

    public function new() : FiliereAnneeCourante
    {
        return new FiliereAnneeCourante;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementFiliereAnneeCourante(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

    /**
    * findOptionsById permet de récupérer la liste des Filiere selon l'ID du Cycle
    * @var $id est l'ID du Cycle à rechercher
    * @return FiliereAnneeCourante[] Un tableau de FiliereAnneeCourante
    */

    public function findOptionsById(int $id) : array
    {
        return $this->createQueryBuilder(alias: 'x')
            ->select(['x.id', "CONCAT(c.libelle, ' en ', n.libelle, ' option ', o.libelle, ' ', a.libelle) as libelle"]) 
            ->leftJoin('x.anneecourante', 'a')
            ->leftJoin('x.filiere', 'f')
            ->leftJoin('f.cycle', 'c')
            ->leftJoin('f.niveau', 'n')
            ->leftJoin('f.options', 'o')
            ->andWhere('f.cycle = :id')
            ->setParameter( 'id',  $id)
            ->orderBy(sort: 'x.id', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}

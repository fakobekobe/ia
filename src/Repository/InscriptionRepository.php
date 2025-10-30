<?php

namespace App\Repository;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\Eleve;
use App\Entity\Inscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementInscription;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Inscription>
 */
class InscriptionRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct($registry, Inscription::class);
    }

    public function new() : Inscription
    {
        return new Inscription;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementInscription(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }

       /**
        * @return Inscription[] Returns an array of Inscription objects
        */
       public function findAllInscriptionByAnneeAcademique(int $id_anneeAcademique): array
       {
           return $this->createQueryBuilder('i')
               ->andWhere('i.anneeAcademique = :id_anneeAcademique')
               ->setParameter('id_anneeAcademique', $id_anneeAcademique)
               ->orderBy('i.id', 'ASC')
               ->getQuery()
               ->getResult()
           ;
       }

       public function getListeEleves() : array
       {
            $this->setRepository(repository: new EleveRepository(registry: $this->registry));
            return $this->getRepository()->findAll();
       }

       public function getClasseById(int $id_classe) : ?Classe
       {
            $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
            return $this->getRepository()->findOneBy(criteria: ['id' => $id_classe]);
       }

       public function getAnneeAcademiqueById(int $id_anneeacademique) : ?AnneeAcademique
       {
            $this->setRepository(repository: new AnneeAcademiqueRepository(registry: $this->registry));
            return $this->getRepository()->findOneBy(criteria: ['id' => $id_anneeacademique]);
       }

       public function getEleveById(int $id_eleve) : ?Eleve
       {
            $this->setRepository(repository: new EleveRepository(registry: $this->registry));
            return $this->getRepository()->findOneBy(criteria: ['id' => $id_eleve]);
       }

       public function inscrire_existe(int $id_eleve, int $id_anneeacademique, int $id_classe) : ?Inscription
       {
            return $this->findOneBy(criteria: ['eleve' => $id_eleve, 'anneeAcademique' => $id_anneeacademique, 'classe' => $id_classe]);
       }

    //    public function findOneBySomeField($value): ?Inscription
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}

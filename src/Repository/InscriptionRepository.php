<?php

namespace App\Repository;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\Eleve;
use App\Entity\Inscription;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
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

    public function new(): Inscription
    {
        return new Inscription;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null,
        ?FormInterface $form = null,
        ?ServiceEntityRepository $repository = null
    ): void {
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

    public function getListeEleves(): array
    {
        $this->setRepository(repository: new EleveRepository(registry: $this->registry));
        return $this->getRepository()->findAll();
    }

    public function getClasseById(int $id_classe): ?Classe
    {
        $this->setRepository(repository: new ClasseRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id_classe]);
    }

    public function getAnneeAcademiqueById(int $id_anneeacademique): ?AnneeAcademique
    {
        $this->setRepository(repository: new AnneeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id_anneeacademique]);
    }

    public function getEleveById(int $id_eleve): ?Eleve
    {
        $this->setRepository(repository: new EleveRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id_eleve]);
    }

    public function inscrire_existe(int $id_eleve, int $id_anneeacademique, int $id_classe): ?Inscription
    {
        return $this->findOneBy(criteria: ['eleve' => $id_eleve, 'anneeAcademique' => $id_anneeacademique, 'classe' => $id_classe]);
    }

    public function findAnneeAcademique(): ?AnneeAcademique
    {
        $this->setRepository(repository: new ConfigurationRepository(registry: $this->registry));
        $id = $this->getRepository()->getIdAnneeCourante(); // Récupérer l'id de l'année courante
        $this->setRepository(repository: new AnneeAcademiqueRepository(registry: $this->registry));
        return $this->getRepository()->findOneBy(criteria: ['id' => $id]);
    }

    public function getNombreEtudiant(int $id_classe): int
    {
        $id_anneeAcademique = $this->findAnneeAcademique();
        $retour = $this->createQueryBuilder('i')
            ->select(['COUNT(i.id) as total'])
            ->andWhere('i.anneeAcademique = :id_anneeAcademique AND i.classe = :id_classe')
            ->setParameters(new ArrayCollection([
                new Parameter('id_anneeAcademique', $id_anneeAcademique),
                new Parameter('id_classe', $id_classe),
            ]))
            ->orderBy('i.id', 'ASC')
            ->getQuery()
            ->getResult();

        return $retour[0]['total'] ?: 0;
    }

    public function getTotalInscriptionByCycle(int $id_cycle): array
    {
        $id_anneeAcademique = $this->findAnneeAcademique();
        return $this->createQueryBuilder('i')
            ->select(['COUNT(i.id) as total', 'g.libelle as genre'])
            ->leftJoin('i.classe', 'c')
            ->leftJoin('c.filiere', 'fa')
            ->leftJoin('fa.filiere', 'f')
            ->leftJoin('i.eleve', 'e')
            ->leftJoin('e.genre', 'g')
            ->andWhere('i.anneeAcademique = :id_anneeAcademique AND f.cycle = :id_cycle')
            ->setParameters(new ArrayCollection([
                new Parameter('id_anneeAcademique', $id_anneeAcademique),
                new Parameter('id_cycle', $id_cycle),
            ]))
            ->groupBy('g.libelle')
            ->orderBy('f.cycle', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getInscription(int $id_eleve): ?Inscription
    {
        return $this->findOneBy(criteria: ['eleve' => $id_eleve, 'anneeAcademique' => $this->findAnneeAcademique()]);
    }

}

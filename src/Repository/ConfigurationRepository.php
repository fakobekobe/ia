<?php

namespace App\Repository;

use App\Entity\Configuration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TraitementConfiguration;
use App\Trait\TraitementTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;

/**
 * @extends ServiceEntityRepository<Configuration>
 */
class ConfigurationRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Configuration::class);
    }

    public function new() : Configuration
    {
        // On retourne la configuration en cours ou on crée une nouvelle
        return $this->getConfiguration() ?: new Configuration;
    }

    /**
     * getConfiguration permet de retourner la configuration en cours
     * @return object|null
     */
    public function getConfiguration() : ?Configuration
    {
        return $this->findOneBy(criteria: ['id' => 1]);
    }

    public function getIdAnneeCourante() : int
    {
        $config = $this->getConfiguration();
        return $config ? $config->getAnneeCourante() : 1;
    }

    public function getIdTypeQuestionnaire() : int
    {
        $config = $this->getConfiguration();
        return $config ? $config->getTypeQuestionnaireQCM() : 1;
    }

    public function getIdTypeQuestionnaireFichier() : int
    {
        $config = $this->getConfiguration();
        return $config ? $config->getTypeQuestionnaireFICHIER() : 1;
    }

    public function initialiserTraitement(
        ?EntityManagerInterface $em = null, 
        ?FormInterface $form = null, 
        ?ServiceEntityRepository $repository = null): void
    {
        $objet = new TraitementConfiguration(em: $em, form: $form, repository: $repository); 
        $this->setTraitement(traitement: $objet);
    }
}

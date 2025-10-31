<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementEvaluation extends TraitementAbstrait
{
    public function __construct(
        protected ?EntityManagerInterface $em = null,
        protected ?FormInterface $form = null,
        protected ?ServiceEntityRepository $repository = null
        
        )
    {
        parent::__construct(em: $this->em, form: $this->form, repository: $this->repository);
    }

    protected function getObjet(mixed ...$donnees): array
    {

        $objet['id'] = ($donnees[0])->getId();
        $objet['filiere'] = ($donnees[0])->getDisciplineFiliere()->getFiliere()->getId();
        $objet['professeur'] = ($donnees[0])->getProfesseur()->getId();
        $liste = $this->repository->getListeDisciplines(id_filiere: $objet['filiere']);
        $objet['discipline'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Discipline', index: ($donnees[0])->getDisciplineFiliere()->getId()) : "<option value=\"\">--- Discipline ---</option>";
        return $objet;
    }

    protected function chaine_data(mixed ...$donnees): string
    {        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $donnees[0]); // $donnees[0] contient la liste des objets

        foreach($donnees[0] as $data)
        {
            $filiere = ucfirst(string: htmlspecialchars(string: $data->getDisciplinefiliere()->getFiliere()->getDescription()));
            $discipline = ucfirst(string: htmlspecialchars(string: $data->getDisciplinefiliere()->getDiscipline()->getNom()));
            $cycle = ucfirst(string: htmlspecialchars(string: $data->getPeriodeacademique()->getCycle()->getLibelle()));
            $periode = ucfirst(string: htmlspecialchars(string: $data->getPeriodeacademique()->getPeriode()->getLibelle()));
            $classe = ucfirst(string: htmlspecialchars(string: $data->getClasse()->getDescription()));
            $type = ucfirst(string: htmlspecialchars(string: $data->getType()->getType()));
            $duree = $data->geDuree();
            $bareme = $data->geBareme();
            $date = $data->getDateHTML();
            
            $nom = $filiere . ' => ' . $discipline . ' => ' . $cycle . ' => ' . ' => ' . 
                    $periode . ' => '. $classe;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $cycle . $separateur . 
            $periode . $separateur . 
            $filiere . $separateur . 
            $discipline . $separateur .
            $classe . $separateur .
            $type . $separateur .
            $duree . $separateur .
            $bareme . $separateur .
            $date . $separateur .
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $data = $this->form->getData();
        $data->setPeriodeacademique($donnees['donnees'][2]['periode']);
        $data->setDisciplinefiliere($donnees['donnees'][2]['discipline']);
        $data->setAnneeacademique($this->repository->findAnneeAcademique());
        $this->em->persist(object: $data);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }
}
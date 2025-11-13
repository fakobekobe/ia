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
        $objet['cycle'] = ($donnees[0])->getPeriodeacademique()->getCycle()->getId();
        $liste = $this->repository->getListePeriodes(id_cycle: $objet['cycle']);
        $objet['periode'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Periode', index: ($donnees[0])->getPeriodeacademique()->getId()) : "<option value=\"\">--- Période ---</option>";
        $liste = $this->repository->getListeFilieres(id_cycle: $objet['cycle']);

        $id_filiere = ($donnees[0])->getDisciplinefiliere()->getFiliere()->getId();
        $objet['filiere'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Filiere', index: $id_filiere) : "<option value=\"\">--- Filière ---</option>";

        $liste = $this->repository->getListeDisciplines(id_filiere: $id_filiere);
        $objet['discipline'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Discipline', index: ($donnees[0])->getDisciplinefiliere()->getId()) : "<option value=\"\">--- Discipline ---</option>";
        
        $liste = $this->repository->getListeClasses(id_filiere: $id_filiere);
        $objet['classe'] = $liste ? Utilitaire::getOptionsSelect(objet:$liste, label: 'Classe', index: ($donnees[0])->getClasse()->getId()) : "<option value=\"\">--- Classe ---</option>";
        
        $objet['typeevaluation'] = ($donnees[0])->getTypeevaluation()->getId();
        $objet['duree'] = ($donnees[0])->getDuree();
        $objet['bareme'] = ($donnees[0])->getBareme();
        $objet['date'] = ($donnees[0])->getDateHTML();
        $objet['dateFin'] = ($donnees[0])->getDateFinHTML();
        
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
            $type = ucfirst(string: htmlspecialchars(string: $data->getTypeevaluation()->getType()));
            $duree = $data->getDuree();
            $bareme = $data->getBareme();
            $date = $data->getDateAffichage();
            $dateFin = $data->getDateFinAffichage();
            
            $nom = $classe . ' => ' . $type . ' => ' . $date;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $cycle . $separateur . 
            $periode . $separateur . 
            $filiere . $separateur . 
            $classe . $separateur .
            $discipline . $separateur .
            $type . $separateur .
            $duree . $separateur .
            $bareme . $separateur .
            $date . $separateur .
            $dateFin . $separateur .
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        $data = $this->form->getData();
        $data->setPeriodeacademique($donnees['donnees'][2]['periode']);
        $data->setDisciplinefiliere($donnees['donnees'][2]['discipline']);
        $data->setClasse($donnees['donnees'][2]['classe']);
        $data->setAnneeacademique($this->repository->findAnneeAcademique());
        $this->em->persist(object: $data);
        $this->em->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }
}
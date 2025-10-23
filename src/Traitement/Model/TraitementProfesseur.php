<?php

namespace App\Traitement\Model;

use App\Traitement\Abstrait\TraitementAbstrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\HttpFoundation\JsonResponse;

class TraitementProfesseur extends TraitementAbstrait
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
        $objet['matricule'] = ($donnees[0])->getMatricule();
        $objet['nom'] = ($donnees[0])->getNom();
        $objet['prenoms'] = ($donnees[0])->getPrenoms();
        $objet['email'] = ($donnees[0])->getEmail();
        $objet['contact'] = ($donnees[0])->getContact();
        $objet['genre'] = ($donnees[0])->getGenre()->getId();
        $objet['civilite'] = ($donnees[0])->getCivilite()->getId();
        $objet['actif'] = ($donnees[0])->isActif();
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
            $matricule = ucfirst(string: htmlspecialchars(string: $data->getMatricule()));
            $nom = ucfirst(string: htmlspecialchars(string: $data->getNom()));
            $prenoms = ucfirst(string: htmlspecialchars(string: $data->getPrenoms()));
            $email = htmlspecialchars(string: $data->getEmail());
            $contact = ucfirst(string: htmlspecialchars(string: $data->getContact()));
            $genre = ucfirst(string: htmlspecialchars(string: $data->getGenre()->getLibelle()));
            $civilite = ucfirst(string: htmlspecialchars(string: $data->getCivilite()->getLibelle()));
            $estActif = $data->isActif() ? 'Oui' : 'Non';
            
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $matricule . $separateur . 
            $nom . $separateur . 
            $prenoms . $separateur . 
            $email . $separateur . 
            $contact . $separateur . 
            $genre . $separateur . 
            $civilite . $separateur . 
            $estActif . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $email) . $v;
        }

        return $tab;
    }

    protected function actionAjouterSucces(mixed ...$donnees) : JsonResponse
    {
        /** @var string $plainPassword */
        $plainPassword = $this->form->get(name: 'plainPassword')->getData();

        $user = $this->form->getData();
        // On encode le mot de passe en claire. $donnees['donnees'][1] est un objet de UserPasswordHasherInterface
        $user->setPassword(password: $donnees['donnees'][1]->hashPassword(user: $user, plainPassword: $plainPassword));

        $this->em->persist(object: $user);
        
        try
        {
            $this->em->flush();
            return new JsonResponse(data: [
                'code' => self::SUCCES,
            ]);
        }catch(UniqueConstraintViolationException $e){
            return new JsonResponse(data: [
                'code' => self::EXCEPTION,
                'exception' => 'Ce Matricule ou cet Email existe déjà.',
            ]);
        }
    }

    public function traitementModifierSucces(mixed $objet = null): JsonResponse
    {
        /** @var string $plainPassword */
        $plainPassword = $this->form->get(name: 'plainPassword')->getData();

        $user = $this->form->getData();
        // On encode le mot de passe en claire. $objet est un objet de UserPasswordHasherInterface
        if($plainPassword)
        {
            $user->setPassword(password: $objet->hashPassword(user: $user, plainPassword: $plainPassword));
        }

        try
        {
            $this->em->flush();
            return new JsonResponse(data: [
                'code' => self::SUCCES,
            ]);
        }catch(UniqueConstraintViolationException $e){
            return new JsonResponse(data: [
                'code' => self::EXCEPTION,
                'exception' => 'Ce Matricule ou cet Email existe déjà.',
            ]);
        }
    }
}
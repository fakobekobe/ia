<?php

namespace App\Controller;

use App\Entity\Eleve;
use App\Form\EleveType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\EleveRepository;

#[Route(path: '/admin/eleve')]
class EleveController extends AbstractController
{
    private const PREFIX_NAME = 'app_eleve';
    private const TYPEFORM = EleveType::class;
    //private TraitementControlleur $controlleur;
    private EleveRepository $repository;

    #[Route(path: '', name: self::PREFIX_NAME, methods: ['GET', 'POST'])]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new Eleve();
        $form = $this->createForm(type: self::TYPEFORM, data: $user);
        $form->handleRequest(request: $request);

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var string $plainPassword */
            $plainPassword = $form->get(name: 'plainPassword')->getData();

            // encode the plain password
            $user->setPassword(password: $userPasswordHasher->hashPassword(user: $user, plainPassword: $plainPassword));

            $entityManager->persist(object: $user);
            $entityManager->flush();

            // do anything else you need here, like send an email

            return $this->redirectToRoute(route: 'app_tableaudebord');
        }

        return $this->render(view: 'admin/eleve/index.html.twig', parameters: [
            'form' => $form->createView(),
        ]);
    }
}

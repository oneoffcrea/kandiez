<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegisterUserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {

        $user = new User();


        $form = $this->createForm(RegisterUserType::class, $user);

        $form->handleRequest($request);

        if($form->isSubmitted() and $form->isSubmitted()){

  
            
            // Récupère le mot de passe en clair depuis le champ RepeatedType "plainPassword"
            $plainPassword = $form->get('plainPassword')->getData();

            // Sécurise : vérifie que le mot de passe n'est pas vide
            if (empty($plainPassword)) {
                $this->addFlash('danger', 'Le mot de passe ne peut pas être vide.');
                // On peut soit réafficher le formulaire, soit rediriger
                return $this->render('user/register.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

            // Hash du mot de passe
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);


            $entityManager->persist($user);
            $entityManager->flush();
        }

        $this->addFlash('success','Creation d\'un utilisateur');
        $this->redirectToRoute('app_home');


        return $this->render('home/index.html.twig', [
         'RegForm' => $form->createView(),
        ]);
    }
}

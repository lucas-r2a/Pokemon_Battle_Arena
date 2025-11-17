<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\LoginType;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class SignController extends AbstractController
{
    #[Route('/signIn', name: 'app_signIn')]
     public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            // encode the plain password
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);
            $entityManager->flush();

            // do anything else you need here, like send an email

            return $this->redirectToRoute('app_login');
        }

        return $this->render('sign/index.html.twig', [
            'form' => $form,
        ]);
    }
    //#[Route('/signUp', name: 'app_signUp')]
    //public function login(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, AuthenticationUtils $authenticationUtils): Response
    //{
    //    $user = new User();
    //    $form = $this->createForm(LoginType::class, $user);
    //    $form->handleRequest($request);
    //    $error = $authenticationUtils->getLastAuthenticationError();
//
    //    // last username entered by the user
    //    $lastUsername = $authenticationUtils->getLastUsername();
//
    //    if ($form->isSubmitted() && $form->isValid()) {
    //        $data = $form->getData();
    //        // dd($data->getEmail());
    //        $email = $data->getEmail();
    //        $password = $data->getPassword();
//
    //        $user = $em->getRepository(User::class)->findOneBy(['email' => $email]);
//
    //        if ($user && $passwordHasher->isPasswordValid($user, $password)) {
    //            $this->addFlash('success', 'Connexion réussie !');
    //            return $this->redirectToRoute('app_dashboard');
    //        } else {
    //            $this->addFlash('error', 'Email ou mot de passe incorrect.');
    //        }
    //    }
//
    //    return $this->render('sign/login.html.twig', [
    //        'form' => $form->createView(),
    //        'last_username' => $lastUsername,
// +//           'error'=> $error,
    //    ]);
    //}

}

<?php

namespace App\Controller;

use App\Entity\Teams;
use App\Form\CreateTeamsType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateTeamsController extends AbstractController
{
    #[Route('/createTeams', name: 'app_create_teams')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $teams = new Teams();
        $form = $this->createForm(CreateTeamsType::class, $teams);
        $form->handleRequest($request);
         if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values
            // but, the original `$task` variable has also been updated
            $teams = $form->getData();
            $teams->setUser($this->getUser());
            $em->persist($teams);
            $em->flush();

            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('create_teams/index.html.twig', [
            'form' => $form,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Teams;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TeamsDetailsController extends AbstractController
{
    #[Route('/teams/details', name: 'app_teams_details')]
    public function show(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $teams = $em->getRepository(Teams::class)->findBy(['user' => $user]);

        if (!$teams) {
            return $this->redirectToRoute('app_my_teams');
        }

        return $this->render('teams_details/index.html.twig', [
            'controller_name' => 'TeamsDetailsController',
            'teams' => $teams,
        ]);
    }
}

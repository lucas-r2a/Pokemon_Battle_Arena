<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TeamsDetailsController extends AbstractController
{
    #[Route('/teams/details', name: 'app_teams_details')]
    public function index(): Response
    {
        return $this->render('teams_details/index.html.twig', [
            'controller_name' => 'TeamsDetailsController',
        ]);
    }
}

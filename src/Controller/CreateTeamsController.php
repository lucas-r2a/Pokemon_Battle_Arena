<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateTeamsController extends AbstractController
{
    #[Route('/create/teams', name: 'app_create_teams')]
    public function index(): Response
    {
        return $this->render('create_teams/index.html.twig', [
            'controller_name' => 'CreateTeamsController',
        ]);
    }
}

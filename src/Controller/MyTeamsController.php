<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MyTeamsController extends AbstractController
{
    #[Route('/my/teams', name: 'app_my_teams')]
    public function index(): Response
    {
        return $this->render('my_teams/index.html.twig', [
            'controller_name' => 'MyTeamsController',
        ]);
    }
}

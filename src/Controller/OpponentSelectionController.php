<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OpponentSelectionController extends AbstractController
{
    #[Route('/opponent/selection', name: 'app_opponent_selection')]
    public function index(): Response
    {
        return $this->render('opponent_selection/index.html.twig', [
            'controller_name' => 'OpponentSelectionController',
        ]);
    }
}

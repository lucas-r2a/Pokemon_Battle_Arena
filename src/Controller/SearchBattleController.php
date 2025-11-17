<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchBattleController extends AbstractController
{
    #[Route('/search/battle', name: 'app_search_battle')]
    public function index(): Response
    {
        return $this->render('search_battle/index.html.twig', [
            'controller_name' => 'SearchBattleController',
        ]);
    }
}

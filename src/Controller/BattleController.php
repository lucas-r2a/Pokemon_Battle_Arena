<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BattleController extends AbstractController
{
    #[Route('/battle', name: 'app_battle')]
    public function index(): Response
    {
        return $this->render('battle/index.html.twig', [
            'controller_name' => 'BattleController',
        ]);
    }
}

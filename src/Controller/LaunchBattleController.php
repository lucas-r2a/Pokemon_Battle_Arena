<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LaunchBattleController extends AbstractController
{
    #[Route('/launch/battle', name: 'app_launch_battle')]
    public function index(): Response
    {
        return $this->render('launch_battle/index.html.twig', [
            'controller_name' => 'LaunchBattleController',
        ]);
    }
}

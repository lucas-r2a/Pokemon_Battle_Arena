<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ResultBattleController extends AbstractController
{
    #[Route('/result/battle', name: 'app_result_battle')]
    public function index(): Response
    {
        return $this->render('result_battle/index.html.twig', [
            'controller_name' => 'ResultBattleController',
        ]);
    }
}

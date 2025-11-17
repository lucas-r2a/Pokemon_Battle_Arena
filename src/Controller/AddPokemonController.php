<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AddPokemonController extends AbstractController
{
    #[Route('/add/pokemon', name: 'app_add_pokemon')]
    public function index(): Response
    {
        return $this->render('add_pokemon/index.html.twig', [
            'controller_name' => 'AddPokemonController',
        ]);
    }
}

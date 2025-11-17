<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PokemonDetailsController extends AbstractController
{
    #[Route('/pokemon/details', name: 'app_pokemon_details')]
    public function index(): Response
    {
        return $this->render('pokemon_details/index.html.twig', [
            'controller_name' => 'PokemonDetailsController',
        ]);
    }
}

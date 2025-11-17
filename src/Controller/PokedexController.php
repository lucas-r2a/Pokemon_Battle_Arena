<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class PokedexController extends AbstractController
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    #[Route('/pokedex', name: 'app_pokedex')]
    public function list(): Response
    {
        $response = $this->client->request('GET', 'https://pokeapi.co/api/v2/pokemon?limit=1025');

        if ($response->getStatusCode() !== 200) {
            return new Response('<h1>Erreur lors de la récupération des Pokémon</h1>', $response->getStatusCode());
        }

        $data = $response->toArray();
        $pokemons = $data['results']; 

        return $this->render('pokedex/list.html.twig', [
            'pokemons' => $pokemons,
    ]   );
    }
}

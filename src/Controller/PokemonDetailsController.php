<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class PokemonDetailsController extends AbstractController
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    #[Route('/pokemonDetails/{id}', name: 'app_pokemon_details')]
    public function show(int $id, Request $request): Response
    {
        $response = $this->client->request('GET', "https://pokeapi.co/api/v2/pokemon/{$id}");

        if ($response->getStatusCode() !== 200) {
            return new Response('<h1>Pokémon non trouvé</h1>', $response->getStatusCode());
        }

        $data = $response->toArray();

        // Si l’utilisateur clique sur le bouton "voir le pokemon"
        if ($request->isMethod('POST')) {
            $pokemon = [
                'name' => $data['name'],
                'id' => $data['id'],
                'height' => $data['height'],
                'weight' => $data['weight'],
                'image' => $data['sprites']['front_default'],
                'types' => array_map(fn($t) => $t['type']['name'], $data['types']),
            ];

            return $this->json($pokemon);
        }

        // Sinon, on affiche la page HTML normale
        return $this->render('pokemon_details/show.html.twig', [
            'pokemon' => $data,
        ]);
    }
}

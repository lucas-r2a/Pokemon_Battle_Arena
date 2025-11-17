<?php

namespace App\Controller;

use App\Entity\PokemonTeam;
use App\Entity\Teams;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class AddPokemonController extends AbstractController
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    #[Route('/pokemon/list/{teamId}', name: 'app_pokemon_list')]
    public function list(int $teamId, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $team = $em->getRepository(Teams::class)->findOneBy([
            'id' => $teamId,
            'user' => $user
        ]);

        if (!$team) {
            return $this->redirectToRoute('app_create_teams');
        }

        $response = $this->client->request('GET', 'https://pokeapi.co/api/v2/pokemon?limit=1025');
        if ($response->getStatusCode() !== 200) {
            return new Response('<h1>Erreur lors de la récupération des Pokémon</h1>', $response->getStatusCode());
        }

        $data = $response->toArray();
        $pokemons = $data['results'];

        return $this->render('add_pokemon/list.html.twig', [
            'pokemons' => $pokemons,
            'team' => $team,
        ]);
    }

    #[Route('/pokemon/add/{pokemonId}/{teamId}', name: 'app_add_pokemon_to_team')]
    public function addPokemon(int $pokemonId, int $teamId, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $team = $em->getRepository(Teams::class)->findOneBy([
            'id' => $teamId,
            'user' => $user
        ]);

        if (!$team) {
            return $this->redirectToRoute('app_create_teams');
        }
         // Vérifier le nombre de Pokémon déjà présents
        $currentPokemonCount = $em->getRepository(PokemonTeam::class)
            ->count(['equipe' => $team]);

        if ($currentPokemonCount >= 6) {
            $this->addFlash('error', 'Vous ne pouvez pas avoir plus de 6 Pokémon dans votre équipe.');
            return $this->redirectToRoute('app_pokemon_list', ['teamId' => $teamId]);
        }

        $response = $this->client->request('GET', "https://pokeapi.co/api/v2/pokemon/{$pokemonId}");
        if ($response->getStatusCode() !== 200) {
            $this->addFlash('error', 'Impossible de récupérer les informations du Pokémon.');
            return $this->redirectToRoute('app_pokemon_list', ['teamId' => $teamId]);
        }
        $pokemonData = $response->toArray();
        $pokemonName = $pokemonData['name'];


        // Création du Pokémon dans l'équipe
        $pokemonTeam = new PokemonTeam();
        $pokemonTeam->setPokemonApiId($pokemonId);
        $pokemonTeam->setEquipe($team   );
        $pokemonTeam->setCreatedAt(new DateTimeImmutable());
        $pokemonTeam->setLevel(1); // Par défaut niveau 1
        $pokemonTeam->setNickname(ucfirst($pokemonName)); // Par défaut sans surnom

        $em->persist($pokemonTeam);
        $em->flush();

        $this->addFlash('success', 'Pokémon ajouté à votre équipe !');

        return $this->redirectToRoute('app_pokemon_list', ['teamId' => $teamId]);
    }
}

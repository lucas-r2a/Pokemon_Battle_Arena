<?php

namespace App\Controller;

use App\Entity\Battle;
use App\Entity\Teams;
use App\Form\BattleSelectionType;
use App\Repository\TeamsRepository;
use App\Repository\BattleRepository;
use App\Service\PokemonService;
use App\Service\CombatService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BattleController extends AbstractController
{
    
    #[Route('/find-battles', name: 'battle_find', methods: ['GET'])]
    public function findOpponents(TeamsRepository $teamsRepo): Response
    {
        $teams = $teamsRepo->findAll();

        return $this->render('battle/find.html.twig', [
            'teams' => $teams,
        ]);
    }

   
    #[Route('/select-opponent', name: 'battle_select_opponent', methods: ['GET'])]
    public function selectOpponent(Request $request, TeamsRepository $teamsRepo): Response
    {
        $playerTeamId = $request->query->get('team');

        if (!$playerTeamId) {
            throw $this->createNotFoundException("Équipe non sélectionnée.");
        }

        $playerTeam = $teamsRepo->find($playerTeamId);
        $opponents = $teamsRepo->findBy(['id' => ['!=' => $playerTeamId]]);

        return $this->render('battle/select_opponent.html.twig', [
            'playerTeam' => $playerTeam,
            'opponents' => $opponents,
        ]);
    }

    
    #[Route('/battle/start', name: 'battle_start', methods: ['POST'])]
    public function start(Request $request,EntityManagerInterface $em,PokemonService $api,CombatService $combatService,TeamsRepository $teamsRepo): Response 
    {
        $form = $this->createForm(BattleSelectionType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->redirectToRoute('battle_find');
        }

        $data = $form->getData();

        /** @var Teams $team1 */
        $team1 = $teamsRepo->find($data['player1']);
        /** @var Teams $team2 */
        $team2 = $teamsRepo->find($data['player2']);

        
        $poke1 = $api->getAll($team1->getName());
        $poke2 = $api->getAll($team2->getName());

        
        $result = $combatService->startBattle($poke1, $poke2);

        
        $winnerTeam = $result['winner'] === $poke1['name'] ? $team1 : $team2;

        
        $battle = new Battle();
        $battle->setStatus('finished');
        $battle->setCreatedAt(new \DateTimeImmutable());
        $battle->setFinishedAt(new \DateTimeImmutable());
        $battle->setPlayer1Equipe($team1);
        $battle->setPlayer2Equipe($team2);
        $battle->setWinnerEquipe($winnerTeam);
        $battle->setBattleData($result);

        $em->persist($battle);
        $em->flush();

        return $this->redirectToRoute('battle_show', ['id' => $battle->getId()]);
    }

    
    #[Route('/battle/{id}', name: 'battle_show', methods: ['GET'])]
    public function show(Battle $battle): Response
    {
        return $this->render('battle/show.html.twig', [
            'battle' => $battle,
            'log' => $battle->getBattleData()['log'] ?? [],
            'winner' => $battle->getWinnerEquipe(),
        ]);
    }

    /**
     * Page résultats finaux
     */
    #[Route('/battle/{id}/result', name: 'battle_result', methods: ['GET'])]
    public function result(Battle $battle): Response
    {
        return $this->render('battle/result.html.twig', [
            'battle' => $battle,
            'winner' => $battle->getWinnerEquipe(),
        ]);
    }
}

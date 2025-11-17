<?php
namespace App\Service;

class CombatService
{
    public function startBattle(array $player, array $opponent): array
    {
        $battleLog = [];
        $playerHP = $player['hp'];
        $opponentHP = $opponent['hp'];

        while ($playerHP > 0 && $opponentHP > 0) {
            // Tour joueur
            $damage = rand(5, 15); // dégâts aléatoires simplifiés
            $opponentHP -= $damage;
            $battleLog[] = "{$player['name']} inflige $damage à {$opponent['name']}";
            if ($opponentHP <= 0) break;

            // Tour adversaire
            $damage = rand(5, 15);
            $playerHP -= $damage;
            $battleLog[] = "{$opponent['name']} inflige $damage à {$player['name']}";
        }

        $winner = $playerHP > 0 ? $player['name'] : $opponent['name'];
        return ['log' => $battleLog, 'winner' => $winner];
    }
}

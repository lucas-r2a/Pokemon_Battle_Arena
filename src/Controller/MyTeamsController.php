<?php

namespace App\Controller;

use App\Entity\Teams;
use App\Repository\TeamsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MyTeamsController extends AbstractController
{
    #[Route('/myteams', name: 'app_my_teams')]
    public function list(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $userteams = $em->getRepository(Teams::class)->findBy(['user' => $user]);
        if (!$userteams) {
            return $this->redirectToRoute('app_create_teams');
        } 

        return $this->render('my_teams/index.html.twig', [
            'teams' => $userteams,
        ]);
    }
}

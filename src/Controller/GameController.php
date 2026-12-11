<?php

namespace App\Controller;

use App\Repository\GameRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/game')]
class GameController extends AbstractController
{
    #[Route('/', name: 'app_game_index', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->render('game/index.html.twig', [
            'games' => $gameRepository->findAllWithReviews()
        ]);
    }

    #[Route('/{id<\d+>}', name: 'app_game_show', methods: ['GET'])]
    public function show(int $id, GameRepository $gameRepository): Response
    {
        $game = $gameRepository->find($id);

        if ($game === null) {
            throw $this->createNotFoundException('Game not found');
        }

        return $this->render('game/show.html.twig', [
            'game' => $game,
        ]);
    }

}

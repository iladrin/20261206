<?php

namespace App\DataFixtures;

use App\Entity\Game;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $game = new Game()
            ->setName('Catan : Sur La Route')
            ->setDescription(
                <<<DESCRIPTION
                    Catan : Sur La Route est un jeu de société de type cartes et
                    de construction. Le jeu est joué sur un plateau de jeu
                    représentant une carte de la planète Terre, avec des continents
                    et des océans. Les joueurs construisent des villes et des routes
                    sur le plateau, en utilisant des cartes de ressources et des
                    pièces de monnaie.
                    DESCRIPTION,
            )
            ->setPrice(13.50)
            ->setPlayerMin(3)
            ->setPlayerMax(4);
        $manager->persist($game);

        $game = new Game()
            ->setName('Behind Shot : À l’Affiche')
            ->setDescription(
                <<<DESCRIPTION
                    Behind Shot : À l'Affiche est un jeu coopératif de logique
                    et de déduction, jouable seul ou à plusieurs. Dans ce jeu de
                    société, retrouvez le format compact de Behind avec une
                    énigme experte de 49 tuiles inspirée des jeux de lettres.
                    DESCRIPTION,
            )
            ->setPrice(8.50)
            ->setPlayerMin(1);
        $manager->persist($game);

        $manager->flush();
    }
}

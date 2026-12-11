<?php

namespace App\DataFixtures;

use App\Entity\Game;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Yaml\Yaml;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $games = [];
        foreach (Yaml::parseFile(__DIR__.'/data/games.yaml') as $key => $data) {
            $game = new Game()
                ->setName($data['name'])
                ->setDescription($data['description'])
                ->setPrice($data['price'])
                ->setPlayerMin($data['player_min'])
                ->setStarred($data['starred'] ?? false)
            ;
            if (isset($data['player_max'])) {
                $game->setPlayerMax($data['player_max']);
            }
            $games[$key] = $game;
            $manager->persist($game);
        }

        foreach (Yaml::parseFile(__DIR__.'/data/reviews.yaml') as $data) {
            if (!isset($games[$data['game']])) {
                throw new \InvalidArgumentException(sprintf('Unknown game reference "%s".', $data['game']));
            }

            $review = new Review()
                ->setScore($data['score'])
                ->setTitle($data['title'] ?? null)
                ->setMessage($data['message'] ?? null);

            $games[$data['game']]->addReview($review);

            $manager->persist($review);
        }

        $manager->flush();
    }
}

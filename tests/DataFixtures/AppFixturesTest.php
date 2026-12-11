<?php

namespace App\Tests\DataFixtures;

use App\DataFixtures\AppFixtures;
use App\Entity\Game;
use App\Entity\Review;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

class AppFixturesTest extends TestCase
{
    public function testLoad(): void
    {
        $persisted = [];
        $manager = $this->createMock(ObjectManager::class);
        $manager->expects(self::exactly(20))->method('persist')->willReturnCallback(static function (object $object) use (&$persisted): void {
            $persisted[] = $object;
        });
        $manager->expects(self::once())->method('flush');

        new AppFixtures()->load($manager);

        $games = array_values(array_filter($persisted, static fn (object $object) => $object instanceof Game));
        $reviews = array_values(array_filter($persisted, static fn (object $object) => $object instanceof Review));
        self::assertCount(10, $games);
        self::assertCount(10, $reviews);

        $gameData = Yaml::parseFile(__DIR__.'/../../src/DataFixtures/data/games.yaml');
        $reviewData = Yaml::parseFile(__DIR__.'/../../src/DataFixtures/data/reviews.yaml');
        $gamesByKey = array_combine(array_keys($gameData), $games);
        foreach ($gameData as $key => $data) {
            $game = $gamesByKey[$key];
            self::assertSame($data['name'], $game->getName());
            self::assertSame($data['description'], $game->getDescription());
            self::assertSame($data['price'], $game->getPrice());
            self::assertSame($data['player_min'], $game->getPlayerMin());
            self::assertSame($data['player_max'] ?? null, $game->getPlayerMax());
            self::assertLessThanOrEqual(10, $game->getReviews()->count());
        }
        foreach ($reviewData as $index => $data) {
            $review = $reviews[$index];
            $game = $gamesByKey[$data['game']];
            self::assertSame($game, $review->getGame());
            self::assertTrue($game->getReviews()->contains($review));
            self::assertSame($data['score'], $review->getScore());
            self::assertSame($data['title'] ?? null, $review->getTitle());
            self::assertSame($data['message'] ?? null, $review->getMessage());
        }
    }
}
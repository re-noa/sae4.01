<?php

namespace App\DataFixtures;

use App\Factory\ForumCategoryFactory;
use App\Factory\ForumPostFactory;
use App\Factory\ForumTopicFactory;
use App\Factory\MemberFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ForumFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $data = json_decode(
            file_get_contents(__DIR__.'/Data/Forums.json'),
            true
        );

        foreach ($data as $categoryName => $topics) {
            $category = ForumCategoryFactory::find(['name' => $categoryName]);

            if (!$category) {
                continue;
            }

            foreach ($topics as $topicData) {
                ForumTopicFactory::createOne([
                    'title' => $topicData['title'],
                    'content' => $topicData['content'],
                    'author' => MemberFactory::random(),
                    'category' => $category,
                    'createdAt' => new \DateTimeImmutable(),
                ]);
            }
        }

        ForumPostFactory::createMany(100, function () {
            return [
                'author' => MemberFactory::random(),
                'topic' => ForumTopicFactory::random(),
            ];
        });
    }

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
            ForumCategoryFixtures::class,
        ];
    }
}

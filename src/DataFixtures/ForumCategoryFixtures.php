<?php

namespace App\DataFixtures;

use App\Factory\ForumCategoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ForumCategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['name' => 'Dev C++', 'color' => 'primary'],
            ['name' => 'Dev C#', 'color' => 'danger'],
            ['name' => 'Dev PHP', 'color' => 'success'],
            ['name' => 'Dev Web', 'color' => 'info'],
            ['name' => 'Question', 'color' => 'warning'],
        ];

        foreach ($categories as $cat) {
            ForumCategoryFactory::createOne($cat);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ForumCategoryFixtures::class,
            MemberFixtures::class,
        ];
    }
}

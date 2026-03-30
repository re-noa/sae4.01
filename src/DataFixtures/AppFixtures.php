<?php

namespace App\DataFixtures;

use App\Factory\MemberFactory;
use App\Factory\SponsorFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        MemberFactory::createMany(20);
        SponsorFactory::createMany(10);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
            SponsorFixtures::class,
            EventFixtures::class,
            RegistrationFixtures::class,
            FeedbackFixtures::class,
        ];
    }
}

<?php

namespace App\DataFixtures;

use App\Entity\Tag;
use App\Enum\TypeEvent;
use App\Factory\EventFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EventFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // My two tests
        $manualEvents = [
            [
                'name' => 'AA - TechEvent',
                'typeEvent' => TypeEvent::APERO,
                'address' => '30 Rue Gambetta',
                'postalCode' => '51100',
                'city' => 'Reims',
                'dateEvent' => \DateTime::createFromFormat('d/m/Y', '20/04/2026'),
                'startTime' => \DateTime::createFromFormat('H:i', '18:00'),
                'maxNPeople' => 30,
            ],
            [
                'name' => 'AA - SacreMeetup',
                'typeEvent' => TypeEvent::MEETUP,
                'address' => '19 Rue Taleyrand',
                'postalCode' => '51100',
                'city' => 'Reims',
                'dateEvent' => \DateTime::createFromFormat('d/m/Y', '01/01/2026'),
                'startTime' => \DateTime::createFromFormat('H:i', '19:30'),
                'maxNPeople' => 30,
            ],
        ];

        foreach ($manualEvents as $eventData) {
            EventFactory::createOne($eventData);
        }

        EventFactory::createMany(20);
    }

    public function getDependencies(): array
    {
        return [
            TagFixtures::class,
            SponsorFixtures::class,
            MemberFixtures::class,
        ];
    }
}

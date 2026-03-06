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
        EventFactory::createSequence([
            [
                'name' => 'AA - TechEvent',
                'typeEvent' => TypeEvent::APERO,
                'address' => '30 Rue Gambetta',
                'postalCode' => '51100',
                'city' => 'Reims',
                'dateEvent' => \DateTime::createFromFormat('d/m/Y', '20/04/2026'),
                'startTime' => \DateTime::createFromFormat('H:i', '18:00'),
                'maxNPeople' => 30,
                'tags' => [
                    $this->getReference('tag_PHP', Tag::class),
                    $this->getReference('tag_Symfony', Tag::class),
                    $this->getReference('tag_Docker', Tag::class),
                ],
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
                'tags' => [
                    $this->getReference('tag_JavaScript', Tag::class),
                    $this->getReference('tag_React', Tag::class),
                    $this->getReference('tag_Node.js', Tag::class),
                ],
            ],
        ]);
    }

    public function getDependencies(): array
    {
        return [
            TagFixtures::class,
        ];
    }
}

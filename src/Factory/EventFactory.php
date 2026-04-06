<?php

namespace App\Factory;

use App\DataFixtures\TagFixtures;
use App\Entity\Event;
use App\Entity\EventImage;
use App\Enum\TypeEvent;
use App\Repository\TagRepository;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * THIS file generates both Events, Registrations and Feedbacks at the same time.
 */
final class EventFactory extends PersistentProxyObjectFactory
{
    public function __construct(private readonly TagRepository $tagRepository)
    {
        parent::__construct();
    }

    public static function class(): string
    {
        return Event::class;
    }

    protected function defaults(): array|callable
    {
        $adresses = [
            ['rue' => '9 Place de l\'Hôtel de Ville', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '17 Rue des Crayères', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '73 Avenue de Champagne', 'cp' => '51200', 'ville' => 'Épernay'],
            ['rue' => '1 Place Foch', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => '52 Rue de Vesle', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '450 Avenue de Laon', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '12 Rue de l\'Arbalète', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '1 Place de la République', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => '43 Boulevard Joffre', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '86 Rue Gambetta', 'cp' => '51100', 'ville' => 'Reims'],
        ];

        $events = [
            'Vernissage & Code' => 'Exposition des créations numériques et démonstration de projets interactifs.',
            'Atelier Créatif Hebdo' => 'Séance de travail sur les projets en cours de l’association.',
            'AG Champagne Art Dev' => 'Assemblée générale annuelle et bilan des projets culturels.',
            'Table Ronde : Art Numérique' => 'Brainstorming sur le prochain festival d’art numérique.',
            'Table Ronde : Tech & Culture' => 'Discussion sur l’impact des technologies dans l’art.',
        ];

        $pickedName = self::faker()->randomKey($events);
        $address = self::faker()->randomElement($adresses);

        return [
            'name' => $pickedName,
            'description' => $events[$pickedName],
            'typeEvent' => self::faker()->randomElement(TypeEvent::cases()),
            'address' => $address['rue'],
            'postalCode' => $address['cp'],
            'city' => $address['ville'],
            'dateEvent' => self::faker()->dateTimeBetween('now', '+1 year'),
            'startTime' => \DateTime::createFromFormat('H:i', self::faker()->randomElement(['16:00', '17:00', '18:00'])),
            'endTime' => \DateTime::createFromFormat('H:i', self::faker()->randomElement(['20:00', '21:00', '22:00'])),
            'maxNPeople' => self::faker()->numberBetween(10, 100),

            'organiser' => MemberFactory::randomOrCreate([
                'roles' => ['ROLE_ORGANISER'],
            ]),

            'sponsors' => SponsorFactory::repository()->count() < 5
                ? SponsorFactory::createMany(5)
                : SponsorFactory::randomRange(0, 5),

            'tags' => [],
        ];
    }

    protected function initialize(): static
    {
        return $this->afterPersist(function (Event $event): void {
            $tagNames = self::faker()->randomElements(TagFixtures::TAGS, rand(1, 3));

            foreach ($tagNames as $tagName) {
                $tag = $this->tagRepository->findOneBy(['name' => $tagName]);
                if ($tag) {
                    $event->addTag($tag);
                }
            }

            $countMembers = MemberFactory::repository()->count();
            if (0 === $countMembers) {
                return;
            }

            $max = $event->getMaxNPeople();
            $nbParticipants = rand(0, min($max, $countMembers, 20));

            $registrations = [];

            if ($nbParticipants > 0) {
                $members = MemberFactory::randomSet($nbParticipants);

                foreach ($members as $member) {
                    $registrations[] = RegistrationFactory::new()->create([
                        'event' => $event,
                        'member' => $member,
                    ]);
                }
            }

            $feedbacks = [
                'Très bon évènement, très intéressant',
                'Super organisation, j’ai appris plein de choses',
                'Intéressant mais trop court',
                'Je recommande vivement !',
                'Ambiance conviviale et instructive',
                'Quelques points à améliorer sur la logistique',
                'Conférencier passionnant et clair',
                'Activités bien conçues et interactives',
                'Excellente opportunité de networking',
                'Contenu enrichissant, j’en veux plus',
                'Le lieu était un peu difficile d’accès',
                'Trop de monde pour bien profiter',
                'Le timing n’était pas idéal',
            ];

            if (count($registrations) > 0) {
                $nbFeedbacks = rand(0, min(3, count($registrations)));

                if ($nbFeedbacks > 0) {
                    $feedbackKeys = (array) array_rand($registrations, $nbFeedbacks);

                    foreach ($feedbackKeys as $key) {
                        $registration = $registrations[$key];
                        $eventDate = $event->getDateEvent();
                        $feedbackDate = (clone $eventDate)->modify('+'.rand(0, 7).' days');

                        FeedbackFactory::new()->create([
                            'registration' => $registration,
                            'date' => $feedbackDate,
                            'comment' => self::faker()->randomElement($feedbacks),
                            'grade' => FeedbackFactory::faker()->numberBetween(1, 5),
                        ]);
                    }
                }
            }

            $nbImages = rand(0, 3);

            if ($nbImages > 0) {
                $projectDir = dirname(__DIR__, 2);

                $images = [
                    $projectDir.'/src/DataFixtures/Data/EventImages/EveImg1.jpg',
                    $projectDir.'/src/DataFixtures/Data/EventImages/EveImg2.jpg',
                    $projectDir.'/src/DataFixtures/Data/EventImages/EveImg3.jpg',
                ];

                for ($i = 0; $i < $nbImages; ++$i) {
                    $path = $images[array_rand($images)];

                    if (!file_exists($path)) {
                        continue;
                    }

                    $img = new EventImage();
                    $img->setImage(file_get_contents($path));
                    $img->setMimeType('image/jpeg');

                    $event->addImage($img);
                }
            }
        });
    }
}

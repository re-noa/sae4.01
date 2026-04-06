<?php

namespace App\DataFixtures;

use App\Factory\EventFactory;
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
        // variable de mes réponses possibles à un forum
        $realisticReplies = [
            'Tu peux partager ton code ? Ça aiderait à comprendre d’où vient l’erreur.',
            'À première vue, ça ressemble à un problème de portée ou d’allocation.',
            'Essaie d’activer les logs en mode debug, tu verras peut-être l’origine du souci.',
            'J’ai déjà eu ce problème, c’était un oubli de return dans une fonction.',
            'Tu utilises quelle version de PHP / Symfony ? Ça peut jouer.',
            'En général, ce genre de bug vient d’un state mal géré.',
            'Regarde si ton objet n’est pas null avant l’appel.',
            'Tu peux tenter un dd() pour vérifier ce que tu reçois.',
            'Je pense que tu devrais utiliser une approche plus orientée objet.',
            'Essaie de vider le cache, parfois ça résout des trucs étranges.',
        ];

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
                $event = null;

                if (isset($topicData['event'])) {
                    $event = EventFactory::find(['name' => $topicData['event']]);

                    if (!$event) {
                        throw new \RuntimeException("Event '{$topicData['event']}' not found in database. Check your JSON.");
                    }
                }

                ForumTopicFactory::createOne([
                    'title' => $topicData['name'],
                    'content' => $topicData['content'],
                    'author' => MemberFactory::random(),
                    'category' => $category,
                    'event' => $event,
                    'createdAt' => new \DateTimeImmutable(),
                ]);
            }
        }

        ForumPostFactory::createMany(150, function () use ($realisticReplies) {
            return [
                'author' => MemberFactory::random(),
                'topic' => ForumTopicFactory::random(),
                'content' => $realisticReplies[array_rand($realisticReplies)],
                'createdAt' => new \DateTimeImmutable(),
            ];
        });
    }

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
            ForumCategoryFixtures::class,
            EventFixtures::class,
        ];
    }
}

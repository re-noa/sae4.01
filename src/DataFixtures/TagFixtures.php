<?php

namespace App\DataFixtures;

use App\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TagFixtures extends Fixture
{
    // usage of an array to avoid to add a new provider
    public const array TAGS = [
        'PHP', 'Symfony', 'JavaScript', 'TypeScript', 'React', 'Vue.js', 'Angular', 'Node.js', 'Python', 'Java', 'C#',
        '.NET', 'Go', 'Rust', 'Docker', 'AWS', 'MySQL', 'PostgreSQL', 'MongoDB',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::TAGS as $tagName) {
            $tag = new Tag();
            $tag->setName($tagName);
            $manager->persist($tag);

            $this->addReference('tag_'.$tagName, $tag);
        }

        $manager->flush();
    }
}

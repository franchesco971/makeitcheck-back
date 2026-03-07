<?php

namespace App\DataFixtures;

use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EventFixtures extends Fixture
{
    public const EVENT_PHOTO = 'event_photo';
    public const EVENT_CLIP = 'event_clip';
    public const EVENT_VIDEO = 'event_video';
    public const EVENT_DEFILE = 'event_defile';
    public const EVENT_FILM = 'event_film';
    public const EVENT_PUB = 'event_pub';
    public const EVENT_SOIREE = 'event_soiree';
    public const EVENT_PLACEMENT = 'event_placement';

    public function load(ObjectManager $manager): void
    {
        $events = [
            self::EVENT_PHOTO => 'Séance photo',
            self::EVENT_CLIP => 'Clip',
            self::EVENT_VIDEO => 'Video promotionnel',
            self::EVENT_DEFILE => 'Défilé',
            self::EVENT_FILM => 'Film',
            self::EVENT_PUB => 'Publicité',
            self::EVENT_SOIREE => 'Soirée',
            self::EVENT_PLACEMENT => 'Placement de produit',
        ];

        foreach ($events as $reference => $label) {
            $event = new Event();
            $event->setLabel($label);
            $manager->persist($event);
            $this->addReference($reference, $event);
        }

        $randomLabels = ['Concert', 'Conférence', 'Exposition', 'Festival', 'Mariage'];
        foreach ($randomLabels as $index => $label) {
            $event = new Event();
            $event->setLabel($label);
            $manager->persist($event);
            $this->addReference('event_random_' . ($index + 1), $event);
        }

        $manager->flush();
    }
}

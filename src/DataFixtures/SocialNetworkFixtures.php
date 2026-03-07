<?php

namespace App\DataFixtures;

use App\Entity\SocialNetwork;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SocialNetworkFixtures extends Fixture
{
    public const SOCIAL_FACEBOOK = 'social_facebook';
    public const SOCIAL_INSTAGRAM = 'social_instagram';
    public const SOCIAL_TWITTER = 'social_twitter';
    public const SOCIAL_LINKEDIN = 'social_linkedin';

    public function load(ObjectManager $manager): void
    {
        $networks = [
            ['label' => 'Facebook', 'constant' => self::SOCIAL_FACEBOOK],
            ['label' => 'Instagram', 'constant' => self::SOCIAL_INSTAGRAM],
            ['label' => 'Twitter', 'constant' => self::SOCIAL_TWITTER],
            ['label' => 'Youtube', 'constant' => self::SOCIAL_LINKEDIN],
        ];

        foreach ($networks as $networkData) {
            $socialNetwork = new SocialNetwork();
            $socialNetwork->setLabel($networkData['label']);
            
            $manager->persist($socialNetwork);
            $this->addReference($networkData['constant'], $socialNetwork);
        }

        $manager->flush();
    }
}

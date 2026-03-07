<?php

namespace App\DataFixtures;

use App\Entity\Link;
use App\Entity\SocialNetwork;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LinkFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $socialNetworks = [
            SocialNetworkFixtures::SOCIAL_FACEBOOK,
            SocialNetworkFixtures::SOCIAL_INSTAGRAM,
            SocialNetworkFixtures::SOCIAL_TWITTER,
            SocialNetworkFixtures::SOCIAL_LINKEDIN,
        ];

        // 10 liens aléatoires associés aux utilisateurs
        for ($i = 0; $i < 10; $i++) {
            $link = new Link();
            $link->setUrl($faker->url());
            
            // Associer à un utilisateur aléatoire
            $userIndex = $i % 4;
            $userReferences = [
                UserFixtures::USER_ADMIN,
                UserFixtures::USER_PHOTOGRAPHER,
                UserFixtures::USER_VIDEOGRAPHER,
                UserFixtures::USER_ORGANIZER,
            ];
            $link->setUser($this->getReference($userReferences[$userIndex], User::class));
            
            // Associer à un réseau social aléatoire
            $link->setSocialNetwork($this->getReference($socialNetworks[array_rand($socialNetworks)], SocialNetwork::class));
            
            $manager->persist($link);
            $this->addReference('link_' . $i, $link);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            SocialNetworkFixtures::class,
        ];
    }
}

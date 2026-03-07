<?php

namespace App\DataFixtures;

use App\Entity\Availability;
use App\Entity\User;
use App\Enum\AvailabilityStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AvailabilityFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $users = [
            UserFixtures::USER_PHOTOGRAPHER,
            UserFixtures::USER_VIDEOGRAPHER,
            UserFixtures::USER_ORGANIZER,
        ];

        // Ajouter également des utilisateurs aléatoires
        for ($i = 0; $i < 9; $i++) {
            $users[] = 'user_random_' . $i;
        }

        // Créer 51 disponibilités sur les 3 prochains mois
        $startDate = new \DateTime();
        $statuses = [AvailabilityStatus::AVAILABLE, AvailabilityStatus::BUSY, AvailabilityStatus::MAYBE];

        $availability = new Availability();
            
        $availability->setStartDate($startDate);
        
        $endDate = (clone $startDate)->modify('+1 month');
        $availability->setEndDate($endDate);
        
        $availability->setStatus($statuses[0]);
        
        // Associer à un utilisateur aléatoire
        $availability->setUser($this->getReference(UserFixtures::USER_TEST, User::class));
        
        $manager->persist($availability);
        
        for ($i = 0; $i < 51; $i++) {
            $availability = new Availability();
            
            $date = (clone $startDate)->modify('+' . $faker->numberBetween(0, 90) . ' days');
            $availability->setStartDate($date);
            
            $endDate = (clone $date)->modify('+' . $faker->numberBetween(1, 7) . ' days');
            $availability->setEndDate($endDate);
            
            $availability->setStatus($statuses[$i % count($statuses)]);
            
            // Associer à un utilisateur aléatoire
            $availability->setUser($this->getReference($users[$i % count($users)], User::class));
            
            $manager->persist($availability);
            $this->addReference('availability_' . $i, $availability);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}

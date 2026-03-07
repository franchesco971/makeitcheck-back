<?php

namespace App\DataFixtures;

use App\Entity\Benefit;
use App\Entity\Rate;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RateFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        // Créer des tarifs pour différentes combinaisons d'utilisateurs et benefits
        $users = [
            UserFixtures::USER_PHOTOGRAPHER,
            UserFixtures::USER_VIDEOGRAPHER,
            UserFixtures::USER_ORGANIZER,
        ];

        $benefits = [
            BenefitFixtures::BENEFIT_PHOTOGRAPHE,
            BenefitFixtures::BENEFIT_DJ,
            BenefitFixtures::BENEFIT_HOTE,
            BenefitFixtures::BENEFIT_BARMAN,
        ];

        $rate = new Rate();
        $rate->setHourRate(12);
        $rate->setDayRate(96);
        $rate->setProvider($this->getReference(UserFixtures::USER_TEST, User::class));
        $rate->setBenefit($this->getReference(BenefitFixtures::BENEFIT_PHOTOGRAPHE, Benefit::class));
        
        $manager->persist($rate);

        for ($i = 0; $i < 11; $i++) {
            $rate = new Rate();
            $rate->setHourRate($faker->randomFloat(2, 10, 100));
            $rate->setDayRate($faker->randomFloat(2, 100, 800));
            $rate->setProvider($this->getReference($users[$i % count($users)], User::class));
            $rate->setBenefit($this->getReference($benefits[$i % count($benefits)], Benefit::class));
            
            $manager->persist($rate);
            $this->addReference('rate_' . $i, $rate);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            BenefitFixtures::class,
        ];
    }
}

<?php

namespace App\DataFixtures;

use App\Entity\Benefit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BenefitFixtures extends Fixture
{
    public const BENEFIT_HOTE = 'benefit_hote';
    public const BENEFIT_BARMAN = 'benefit_barman';
    public const BENEFIT_PHOTOGRAPHE = 'benefit_photographe';
    public const BENEFIT_DJ = 'benefit_dj';

    public function load(ObjectManager $manager): void
    {
        $benefits = [
            self::BENEFIT_HOTE => 'Hôte/Hôtesse',
            self::BENEFIT_BARMAN => 'Barman/Barmaid',
            self::BENEFIT_PHOTOGRAPHE => 'Photographe',
            self::BENEFIT_DJ => 'DJ',
        ];

        foreach ($benefits as $reference => $label) {
            $benefit = new Benefit();
            $benefit->setLabel($label);
            $manager->persist($benefit);
            $this->addReference($reference, $benefit);
        }

        $randomLabels = [
            'Make-up artist',
            'Styliste',
            'Vidéaste',
            'Technicien son',
            'Éclairagiste',
        ];
        
        foreach ($randomLabels as $index => $label) {
            $benefit = new Benefit();
            $benefit->setLabel($label);
            $manager->persist($benefit);
            $this->addReference('benefit_random_' . ($index + 1), $benefit);
        }

        $manager->flush();
    }
}

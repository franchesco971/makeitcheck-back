<?php

namespace App\DataFixtures;

use App\Entity\VatRate;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VatRateFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $rates = [
            ['label' => 'TVA normale 20%', 'rate' => '0.200'],
            ['label' => 'TVA intermédiaire 10%', 'rate' => '0.100'],
            ['label' => 'TVA réduite 5,5%', 'rate' => '0.055'],
            ['label' => 'TVA super réduite 2,1%', 'rate' => '0.021'],
        ];

        foreach ($rates as $index => $rateData) {
            $vatRate = new VatRate();
            $vatRate->setLabel($rateData['label']);
            $vatRate->setRate($rateData['rate']);
            
            $manager->persist($vatRate);
            $this->addReference('vat_rate_' . $index, $vatRate);
        }

        $manager->flush();
    }
}

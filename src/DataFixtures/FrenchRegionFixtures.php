<?php

namespace App\DataFixtures;

use App\Entity\FrenchRegion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FrenchRegionFixtures extends Fixture
{
    public const REGION_IDF = 'region_idf';
    public const REGION_PACA = 'region_paca';
    public const REGION_AURA = 'region_aura';
    public const REGION_NAQ = 'region_naq';
    public const REGION_OCC = 'region_occ';

    public function load(ObjectManager $manager): void
    {
        $regions = [
            ['label' => 'Île-de-France', 'id' => '11', 'constant' => self::REGION_IDF],
            ['label' => "Provence-Alpes-Côte d'Azur", 'id' => '93', 'constant' => self::REGION_PACA],
            ['label' => 'Auvergne-Rhône-Alpes', 'id' => '84', 'constant' => self::REGION_AURA],
            ['label' => 'Nouvelle-Aquitaine', 'id' => '75', 'constant' => self::REGION_NAQ],
            ['label' => 'Occitanie', 'id' => '76', 'constant' => self::REGION_OCC],
            ['label' => 'Hauts-de-France', 'id' => '32'],
            ['label' => 'Grand Est', 'id' => '44'],
            ['label' => 'Pays de la Loire', 'id' => '52'],
            ['label' => 'Bretagne', 'id' => '53'],
            ['label' => 'Normandie', 'id' => '28'],
            ['label' => 'Bourgogne-Franche-Comté', 'id' => '27'],
            ['label' => 'Centre-Val de Loire', 'id' => '24'],
            ['label' => 'Corse', 'id' => '94'],
            ['label' => 'Guadeloupe', 'id' => '01'],
            ['label' => 'Martinique', 'id' => '02'],
            ['label' => 'Guyane', 'id' => '03'],
            ['label' => 'La Réunion', 'id' => '04'],
            ['label' => 'Mayotte', 'id' => '06'],
        ];

        foreach ($regions as $index => $regionData) {
            $region = new FrenchRegion();
            $region->setId($regionData['id']);
            $region->setLabel($regionData['label']);
            
            $manager->persist($region);
            
            if (isset($regionData['constant'])) {
                $this->addReference($regionData['constant'], $region);
            } else {
                $this->addReference('region_' . $index, $region);
            }
        }

        $manager->flush();
    }
}

<?php

namespace App\DataFixtures;

use App\Entity\FrenchDepartment;
use App\Entity\Location;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LocationFixtures extends Fixture implements DependentFixtureInterface
{
    public const LOCATION_PARIS_ZENITH = 'location_paris_zenith';
    public const LOCATION_MARSEILLE_DOME = 'location_marseille_dome';
    public const LOCATION_LYON_HALLE = 'location_lyon_halle';

    public function load(ObjectManager $manager): void
    {
        $locations = [
            [
                'address' => '211 Avenue Jean Jaurès',
                'zipcode' => '75019',
                'city' => 'Paris',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_PARIS,
                'constant' => self::LOCATION_PARIS_ZENITH,
            ],
            [
                'address' => '48 Avenue de Saint-Just',
                'zipcode' => '13013',
                'city' => 'Marseille',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_BOUCHES_DU_RHONE,
                'constant' => self::LOCATION_MARSEILLE_DOME,
            ],
            [
                'address' => '20 Place Antonin Perrin',
                'zipcode' => '69007',
                'city' => 'Lyon',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_RHONE,
                'constant' => self::LOCATION_LYON_HALLE,
            ],
            [
                'address' => 'Avenue Jean Alfonséa',
                'zipcode' => '33270',
                'city' => 'Floirac',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_GIRONDE,
            ],
            [
                'address' => 'Rue Théodore Monod',
                'zipcode' => '31520',
                'city' => 'Ramonville-Saint-Agne',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_HAUTE_GARONNE,
            ],
            [
                'address' => '1 Boulevard de la Croisette',
                'zipcode' => '06400',
                'city' => 'Cannes',
                'country' => 'France',
                'department' => 'dept_6',
            ],
            [
                'address' => 'Avenue du Président Wilson',
                'zipcode' => '93216',
                'city' => 'Saint-Denis',
                'country' => 'France',
                'department' => 'dept_2',
            ],
            [
                'address' => '8 Boulevard de Bercy',
                'zipcode' => '75012',
                'city' => 'Paris',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_PARIS,
            ],
            [
                'address' => 'Rue Madeleine Roch',
                'zipcode' => '84100',
                'city' => 'Orange',
                'country' => 'France',
                'department' => 'dept_5',
            ],
            [
                'address' => 'Route des Batailles',
                'zipcode' => '74500',
                'city' => 'Évian-les-Bains',
                'country' => 'France',
                'department' => 'dept_9',
            ],
            [
                'address' => '1 Boulevard Poissonnière',
                'zipcode' => '75002',
                'city' => 'Paris',
                'country' => 'France',
                'department' => FrenchDepartmentFixtures::DEPT_PARIS,
            ],
        ];

        foreach ($locations as $index => $locationData) {
            $location = new Location();
            $location->setAddress($locationData['address']);
            $location->setZipcode($locationData['zipcode']);
            $location->setCity($locationData['city']);
            $location->setCountry($locationData['country']);
            $location->setFrenchDepartment($this->getReference($locationData['department'], FrenchDepartment::class));
            
            $manager->persist($location);
            
            if (isset($locationData['constant'])) {
                $this->addReference($locationData['constant'], $location);
            } else {
                $this->addReference('location_' . $index, $location);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            FrenchDepartmentFixtures::class,
        ];
    }
}

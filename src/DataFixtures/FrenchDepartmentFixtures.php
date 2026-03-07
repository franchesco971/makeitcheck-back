<?php

namespace App\DataFixtures;

use App\Entity\FrenchDepartment;
use App\Entity\FrenchRegion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class FrenchDepartmentFixtures extends Fixture implements DependentFixtureInterface
{
    public const DEPT_PARIS = 'dept_paris';
    public const DEPT_BOUCHES_DU_RHONE = 'dept_bouches_du_rhone';
    public const DEPT_RHONE = 'dept_rhone';
    public const DEPT_GIRONDE = 'dept_gironde';
    public const DEPT_HAUTE_GARONNE = 'dept_haute_garonne';

    public function load(ObjectManager $manager): void
    {
        $departments = [
            ['label' => 'Paris', 'id' => '75', 'region' => FrenchRegionFixtures::REGION_IDF, 'constant' => self::DEPT_PARIS],
            ['label' => 'Hauts-de-Seine', 'id' => '92', 'region' => FrenchRegionFixtures::REGION_IDF],
            ['label' => 'Seine-Saint-Denis', 'id' => '93', 'region' => FrenchRegionFixtures::REGION_IDF],
            ['label' => 'Val-de-Marne', 'id' => '94', 'region' => FrenchRegionFixtures::REGION_IDF],
            ['label' => 'Bouches-du-Rhône', 'id' => '13', 'region' => FrenchRegionFixtures::REGION_PACA, 'constant' => self::DEPT_BOUCHES_DU_RHONE],
            ['label' => 'Var', 'id' => '83', 'region' => FrenchRegionFixtures::REGION_PACA],
            ['label' => 'Alpes-Maritimes', 'id' => '06', 'region' => FrenchRegionFixtures::REGION_PACA],
            ['label' => 'Rhône', 'id' => '69', 'region' => FrenchRegionFixtures::REGION_AURA, 'constant' => self::DEPT_RHONE],
            ['label' => 'Isère', 'id' => '38', 'region' => FrenchRegionFixtures::REGION_AURA],
            ['label' => 'Haute-Savoie', 'id' => '74', 'region' => FrenchRegionFixtures::REGION_AURA],
            ['label' => 'Gironde', 'id' => '33', 'region' => FrenchRegionFixtures::REGION_NAQ, 'constant' => self::DEPT_GIRONDE],
            ['label' => 'Pyrénées-Atlantiques', 'id' => '64', 'region' => FrenchRegionFixtures::REGION_NAQ],
            ['label' => 'Charente-Maritime', 'id' => '17', 'region' => FrenchRegionFixtures::REGION_NAQ],
            ['label' => 'Haute-Garonne', 'id' => '31', 'region' => FrenchRegionFixtures::REGION_OCC, 'constant' => self::DEPT_HAUTE_GARONNE],
            ['label' => 'Hérault', 'id' => '34', 'region' => FrenchRegionFixtures::REGION_OCC],
            ['label' => 'Gard', 'id' => '30', 'region' => FrenchRegionFixtures::REGION_OCC],
            ['label' => 'Loire-Atlantique', 'id' => '44', 'region' => 'region_7'],
            ['label' => 'Ille-et-Vilaine', 'id' => '35', 'region' => 'region_8'],
            ['label' => 'Nord', 'id' => '59', 'region' => 'region_5'],
            ['label' => 'Bas-Rhin', 'id' => '67', 'region' => 'region_6'],
            ['label' => 'Meurthe-et-Moselle', 'id' => '54', 'region' => 'region_6'],
            ['label' => 'Calvados', 'id' => '14', 'region' => 'region_9'],
            ['label' => 'Seine-Maritime', 'id' => '76', 'region' => 'region_9'],
            ['label' => 'Côte-d\'Or', 'id' => '21', 'region' => 'region_10'],
            ['label' => 'Doubs', 'id' => '25', 'region' => 'region_10'],
            ['label' => 'Loiret', 'id' => '45', 'region' => 'region_11'],
            ['label' => 'Indre-et-Loire', 'id' => '37', 'region' => 'region_11'],
        ];

        foreach ($departments as $index => $deptData) {
            $department = new FrenchDepartment();
            $department->setId($deptData['id']);
            $department->setLabel($deptData['label']);
            $department->setRegion($this->getReference($deptData['region'], FrenchRegion::class));
            
            $manager->persist($department);
            
            if (isset($deptData['constant'])) {
                $this->addReference($deptData['constant'], $department);
            } else {
                $this->addReference('dept_' . $index, $department);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            FrenchRegionFixtures::class,
        ];
    }
}

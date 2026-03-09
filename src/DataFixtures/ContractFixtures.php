<?php

namespace App\DataFixtures;

use App\Entity\Benefit;
use App\Entity\Contract;
use App\Entity\ModelContract;
use App\Entity\Project;
use App\Enum\ContractStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ContractFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $modelContracts = [
            ModelContractFixtures::MODEL_STANDARD,
            ModelContractFixtures::MODEL_PREMIUM,
            ModelContractFixtures::MODEL_BASIC,
            ModelContractFixtures::MODEL_ENTREPRISE,
            ModelContractFixtures::MODEL_INDEPENDANT,
            ModelContractFixtures::MODEL_ASSOCIATION,
        ];

        $benefits = [
            BenefitFixtures::BENEFIT_PHOTOGRAPHE,
            BenefitFixtures::BENEFIT_DJ,
            BenefitFixtures::BENEFIT_HOTE,
            BenefitFixtures::BENEFIT_BARMAN,
        ];

        $contract = new Contract();
        $contract->setTitle('contrat de test');
        $contract->setDescription($faker->paragraph());
        $contract->setStatus(ContractStatus::PENDING);
        $contract->setHourRate($faker->randomFloat(2, 20, 100));
        $contract->setDailyRate($faker->randomFloat(2, 150, 800));
        $contract->setContractDate($faker->dateTimeBetween('now', '+10 days'));
        $contract->setScore(1);
        $contract->setModelContract($this->getReference(ModelContractFixtures::MODEL_STANDARD, ModelContract::class));
        $contract->setBenefit($this->getReference(BenefitFixtures::BENEFIT_PHOTOGRAPHE, Benefit::class));
        $contract->setProject($this->getReference('project_test', Project::class));

        $manager->persist($contract);
        $this->addReference('contract_test', $contract);

        for ($i = 0; $i < 20; $i++) {
            $contract = new Contract();
            $contract->setTitle($faker->sentence(4));
            $contract->setDescription($faker->paragraph());
            $contract->setStatus(ContractStatus::PENDING);
            $contract->setHourRate($faker->randomFloat(2, 20, 100));
            $contract->setDailyRate($faker->randomFloat(2, 150, 800));

            // 50% de chance d'avoir un contractDate
            if ($faker->boolean(50)) {
                $contract->setContractDate($faker->dateTimeBetween('now', '+10 days'));
            }

            // 50% de chance d'avoir un score
            if ($faker->boolean(50)) {
                $contract->setScore($faker->randomFloat(1, 1, 5));
            }

            $contract->setModelContract($this->getReference($modelContracts[$i % count($modelContracts)], ModelContract::class));
            $contract->setBenefit($this->getReference($benefits[$i % count($benefits)], Benefit::class));

            // Associer à un projet (18 projets disponibles, répartis sur les 20 contrats)
            $contract->setProject($this->getReference('project_' . ($i % 18), Project::class));

            $manager->persist($contract);
            $this->addReference('contract_' . $i, $contract);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ModelContractFixtures::class,
            BenefitFixtures::class,
            ProjectFixtures::class,
        ];
    }
}

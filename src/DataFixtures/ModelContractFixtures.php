<?php

namespace App\DataFixtures;

use App\Entity\ModelContract;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ModelContractFixtures extends Fixture
{
    public const MODEL_STANDARD = 'model_standard';
    public const MODEL_PREMIUM = 'model_premium';
    public const MODEL_BASIC = 'model_basic';
    public const MODEL_ENTREPRISE = 'model_entreprise';
    public const MODEL_INDEPENDANT = 'model_independant';
    public const MODEL_ASSOCIATION = 'model_association';

    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
        
        $models = [
            ['file' => 'contrat-standard.pdf', 'constant' => self::MODEL_STANDARD],
            ['file' => 'contrat-premium.pdf', 'constant' => self::MODEL_PREMIUM],
            ['file' => 'contrat-basic.pdf', 'constant' => self::MODEL_BASIC],
            ['file' => 'contrat-entreprise.pdf', 'constant' => self::MODEL_ENTREPRISE],
            ['file' => 'contrat-independant.pdf', 'constant' => self::MODEL_INDEPENDANT],
            ['file' => 'contrat-association.pdf', 'constant' => self::MODEL_ASSOCIATION],
        ];

        foreach ($models as $modelData) {
            $modelContract = new ModelContract();
            $modelContract->setFile($modelData['file']);
            
            $manager->persist($modelContract);
            $this->addReference($modelData['constant'], $modelContract);
        }

        $manager->flush();
    }
}

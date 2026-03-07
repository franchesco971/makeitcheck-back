<?php

namespace App\DataFixtures;

use App\Entity\Contract;
use App\Entity\Request;
use App\Entity\User;
use App\Enum\RequestStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RequestFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $users = [
            UserFixtures::USER_PHOTOGRAPHER,
            UserFixtures::USER_VIDEOGRAPHER,
            UserFixtures::USER_ORGANIZER,
            UserFixtures::USER_ADMIN,
        ];

        $statuses = [RequestStatus::SUBMITTED, RequestStatus::CONFIRMED, RequestStatus::REJECTED];

        for ($i = 0; $i < 13; $i++) {
            $request = new Request();
            $request->setRequestStatus($statuses[$i % count($statuses)]);
            
            // Associer à un contrat (limité à 20 contrats disponibles)
            $contractIndex = $i % 20;
            $request->setContract($this->getReference('contract_' . $contractIndex, Contract::class));
            
            $request->setProvider($this->getReference($users[$i % count($users)], User::class));
            
            // Champs Yousign (pour certaines requests)
            if ($i % 3 === 0 && $request->getRequestStatus() === RequestStatus::CONFIRMED) {
                $request->setYousignSignatureRequestId('sr_' . $faker->uuid());
                $request->setSignedDocumentUrl('https://yousign.app/documents/' . $faker->uuid() . '.pdf');
                $request->setYousignStatus('done');
                $request->setConfirmationDate($faker->dateTimeBetween('-5 days', 'now'));
            }
            
            $manager->persist($request);
            $this->addReference('request_' . $i, $request);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            ContractFixtures::class,
        ];
    }
}

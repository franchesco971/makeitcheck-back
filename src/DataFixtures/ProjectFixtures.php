<?php

namespace App\DataFixtures;

use App\Entity\Event;
use App\Entity\Location;
use App\Entity\Project;
use App\Entity\User;
use App\Enum\ProjectStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $events = [
            EventFixtures::EVENT_PHOTO,
            EventFixtures::EVENT_CLIP,
            EventFixtures::EVENT_VIDEO,
            EventFixtures::EVENT_DEFILE,
            EventFixtures::EVENT_FILM,
            EventFixtures::EVENT_PUB,
            EventFixtures::EVENT_SOIREE,
            EventFixtures::EVENT_PLACEMENT,
        ];

        $locations = [
            LocationFixtures::LOCATION_PARIS_ZENITH,
            LocationFixtures::LOCATION_MARSEILLE_DOME,
            LocationFixtures::LOCATION_LYON_HALLE,
        ];

        $users = [
            UserFixtures::USER_PHOTOGRAPHER,
            UserFixtures::USER_VIDEOGRAPHER,
            UserFixtures::USER_ORGANIZER,
            UserFixtures::USER_ADMIN,
        ];

        $project = new Project();
        $project->setTitle('project test');
        $project->setDescription('project test description');

        $startDate = $faker->dateTimeBetween('+1 week', '+2 weeks');
        $project->setStartDate(\DateTime::createFromInterface($startDate));

        $endDate = (clone $startDate)->modify('+1 day');
        $project->setEndDate(\DateTime::createFromInterface($endDate));

        $deadlineDate = (clone $startDate)->modify('-2 days');
        $project->setDeadlineDate(\DateTime::createFromInterface($deadlineDate));

        $project->setStatus(ProjectStatus::PENDING);
        $project->setTransportFree($faker->boolean(50));

        $project->setEvent($this->getReference(EventFixtures::EVENT_PHOTO, Event::class));
        $project->setLocation($this->getReference(LocationFixtures::LOCATION_PARIS_ZENITH, Location::class));
        $project->setApplicant($this->getReference(UserFixtures::USER_ADMIN, User::class));
        $manager->persist($project);
        $this->addReference('project_test', $project);

        for ($i = 0; $i < 18; $i++) {
            $project = new Project();
            $project->setTitle($faker->sentence(3));
            $project->setDescription($faker->paragraph());

            $startDate = $faker->dateTimeBetween('now', '+6 months');
            $project->setStartDate(\DateTime::createFromInterface($startDate));

            $endDate = (clone $startDate)->modify('+' . $faker->numberBetween(1, 30) . ' days');
            $project->setEndDate(\DateTime::createFromInterface($endDate));

            $deadlineDate = (clone $startDate)->modify('-' . $faker->numberBetween(10, 30) . ' days');
            $project->setDeadlineDate(\DateTime::createFromInterface($deadlineDate));

            $project->setStatus(ProjectStatus::PENDING);
            $project->setTransportFree($faker->boolean(50));

            $project->setEvent($this->getReference($events[$i % count($events)], Event::class));
            $project->setLocation($this->getReference($locations[$i % count($locations)], Location::class));
            $project->setApplicant($this->getReference($users[$i % count($users)], User::class));

            $manager->persist($project);
            $this->addReference('project_' . $i, $project);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EventFixtures::class,
            LocationFixtures::class,
            UserFixtures::class,
        ];
    }
}

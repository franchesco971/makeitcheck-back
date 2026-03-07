<?php

namespace App\DataFixtures;

use App\Entity\Job;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const USER_ADMIN = 'user_admin';
    public const USER_PHOTOGRAPHER = 'user_photographer';
    public const USER_TEST = 'user_test';
    public const USER_VIDEOGRAPHER = 'user_videographer';
    public const USER_ORGANIZER = 'user_organizer';

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Utilisateurs spécifiques
        $users = [
            [
                'email' => 'admin_mic@yopmail.com',
                'password' => 'admin',
                'firstName' => 'Admin',
                'lastName' => 'MakeItBook',
                'roles' => ['ROLE_ADMIN'],
                'job' => JobFixtures::JOB_ADMIN,
                'constant' => self::USER_ADMIN,
            ],
            [
                'email' => 'test_mic@yopmail.com',
                'password' => 'password',
                'firstName' => 'Sony',
                'lastName' => 'Martin',
                'roles' => ['ROLE_USER'],
                'job' => JobFixtures::JOB_PHOTOGRAPHE,
                'constant' => self::USER_TEST,
            ],
            [
                'email' => 'photographer@example.com',
                'password' => 'photo123',
                'firstName' => 'Sophie',
                'lastName' => 'Martin',
                'roles' => ['ROLE_USER'],
                'job' => JobFixtures::JOB_PHOTOGRAPHE,
                'constant' => self::USER_PHOTOGRAPHER,
            ],
            [
                'email' => 'videographer@example.com',
                'password' => 'video123',
                'firstName' => 'Thomas',
                'lastName' => 'Dubois',
                'roles' => ['ROLE_USER'],
                'job' => 'job_random_5', // Vidéaste
                'constant' => self::USER_VIDEOGRAPHER,
            ],
            [
                'email' => 'organizer@example.com',
                'password' => 'orga123',
                'firstName' => 'Marie',
                'lastName' => 'Lefebvre',
                'roles' => ['ROLE_USER'],
                'job' => JobFixtures::JOB_ORGANISATEUR,
                'constant' => self::USER_ORGANIZER,
            ],
        ];

        foreach ($users as $userData) {
            $user = new User();
            $user->setEmail($userData['email']);
            $user->setPassword($this->passwordHasher->hashPassword($user, $userData['password']));
            $user->setFirstName($userData['firstName']);
            $user->setLastName($userData['lastName']);
            $user->setRoles($userData['roles']);
            $user->setJob($this->getReference($userData['job'], Job::class));

            $manager->persist($user);
            $this->addReference($userData['constant'], $user);
        }

        // Utilisateurs aléatoires
        $faker = \Faker\Factory::create('fr_FR');
        $jobs = [
            'job_random_2', // DJ
            JobFixtures::JOB_REALISATEUR,
            JobFixtures::JOB_PRODUCTEUR,
            JobFixtures::JOB_MAKEUP,
            JobFixtures::JOB_STYLISTE,
        ];

        for ($i = 0; $i < 9; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->email());
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
            $user->setFirstName($faker->firstName());
            $user->setLastName($faker->lastName());
            $user->setRoles(['ROLE_USER']);
            $user->setJob($this->getReference($jobs[array_rand($jobs)], Job::class));

            $manager->persist($user);
            $this->addReference('user_random_' . $i, $user);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            JobFixtures::class,
        ];
    }
}

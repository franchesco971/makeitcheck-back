<?php

namespace App\DataFixtures;

use App\Entity\Job;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class JobFixtures extends Fixture
{
    public const JOB_ADMIN = 'job_admin';
    public const JOB_PHOTOGRAPHE = 'job_photographe';
    public const JOB_MAKEUP = 'job_makeup';
    public const JOB_STYLISTE = 'job_styliste';
    public const JOB_REALISATEUR = 'job_realisateur';
    public const JOB_PRODUCTEUR = 'job_producteur';
    public const JOB_ORGANISATEUR = 'job_organisateur';
    public const JOB_MARQUE = 'job_marque';

    public function load(ObjectManager $manager): void
    {
        $jobs = [
            self::JOB_ADMIN => 'Administrateur',
            self::JOB_PHOTOGRAPHE => 'Photographe',
            self::JOB_MAKEUP => 'Make-up artist',
            self::JOB_STYLISTE => 'Styliste',
            self::JOB_REALISATEUR => 'Réalisateur',
            self::JOB_PRODUCTEUR => 'Producteur',
            self::JOB_ORGANISATEUR => 'Organisateur',
            self::JOB_MARQUE => 'Marque',
        ];

        foreach ($jobs as $reference => $label) {
            $job = new Job();
            $job->setLabel($label);
            $manager->persist($job);
            $this->addReference($reference, $job);
        }

        $randomLabels = ['Décorateur', 'DJ', 'Traiteur', 'Fleuriste', 'Vidéaste'];
        foreach ($randomLabels as $index => $label) {
            $job = new Job();
            $job->setLabel($label);
            $manager->persist($job);
            $this->addReference('job_random_' . ($index + 1), $job);
        }

        $manager->flush();
    }
}

<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\User;
use App\Enum\AvailabilityStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Availability>
 */
class AvailabilityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Availability::class);
    }

    /**
     * Trouve les disponibilités d'un utilisateur pour une période donnée
     */
    public function findByUserAndDateRange(User $user, \DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.user = :user')
            ->andWhere('a.startDate <= :end')
            ->andWhere('a.endDate >= :start')
            ->setParameter('user', $user)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('a.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les utilisateurs disponibles pour une période donnée
     */
    public function findAvailableUsersForPeriod(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
            ->select('DISTINCT u')
            ->join('a.user', 'u')
            ->andWhere('a.startDate <= :end')
            ->andWhere('a.endDate >= :start')
            ->andWhere('a.status = :status')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->setParameter('status', AvailabilityStatus::AVAILABLE)
            ->getQuery()
            ->getResult();
    }
}

<?php

namespace App\Repository;

use App\Entity\FrenchRegion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method FrenchRegion|null find($id, $lockMode = null, $lockVersion = null)
 * @method FrenchRegion|null findOneBy(array $criteria, array $orderBy = null)
 * @method FrenchRegion[]    findAll()
 * @method FrenchRegion[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FrenchRegionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FrenchRegion::class);
    }

    // /**
    //  * @return FrenchRegion[] Returns an array of FrenchRegion objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('f.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?FrenchRegion
    {
        return $this->createQueryBuilder('f')
            ->andWhere('f.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}

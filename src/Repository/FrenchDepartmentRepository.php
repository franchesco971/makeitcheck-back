<?php

namespace App\Repository;

use App\Entity\FrenchDepartment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method FrenchDepartment|null find($id, $lockMode = null, $lockVersion = null)
 * @method FrenchDepartment|null findOneBy(array $criteria, array $orderBy = null)
 * @method FrenchDepartment[]    findAll()
 * @method FrenchDepartment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FrenchDepartmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FrenchDepartment::class);
    }

    // /**
    //  * @return FrenchDepartment[] Returns an array of FrenchDepartment objects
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
    public function findOneBySomeField($value): ?FrenchDepartment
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

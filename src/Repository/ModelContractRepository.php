<?php

namespace App\Repository;

use App\Entity\ModelContract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method ModelContract|null find($id, $lockMode = null, $lockVersion = null)
 * @method ModelContract|null findOneBy(array $criteria, array $orderBy = null)
 * @method ModelContract[]    findAll()
 * @method ModelContract[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ModelContractRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModelContract::class);
    }

    // /**
    //  * @return ModelContract[] Returns an array of ModelContract objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('m.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?ModelContract
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}

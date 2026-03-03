<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', \get_class($user)));
        }

        $user->setPassword($newHashedPassword);
        $em = $this->getEntityManager();
        $em->persist($user);
        $em->flush();
    }

    /**
     * Recherche de prestataires avec filtres avancés
     *
     * @param array $filters Filtres de recherche (query, eventId, page, limit)
     * @return array Tableau avec 'items' et 'total'
     */
    public function searchProviders(array $filters): array
    {
        $query = $filters['query'] ?? '';
        $eventId = $filters['eventId'] ?? null;
        $page = $filters['page'] ?? 1;
        $limit = $filters['limit'] ?? 20;
        $offset = ($page - 1) * $limit;

        // Construction de la requête principale
        $qb = $this->createQueryBuilder('u')
            ->andWhere('u.roles LIKE :providerRole')
            ->setParameter('providerRole', '%ROLE_PROVIDER%');

        // Filtre par texte de recherche
        if (!empty($query)) {
            $qb->andWhere('
                LOWER(u.firstName) LIKE LOWER(:query) OR
                LOWER(u.lastName) LIKE LOWER(:query) OR
                LOWER(u.email) LIKE LOWER(:query) OR
                LOWER(u.username) LIKE LOWER(:query)
            ')
            ->setParameter('query', '%' . $query . '%');
        }

        // Filtre par événement via les projets/contrats
        if ($eventId) {
            $qb->innerJoin('u.requests', 'req')
               ->innerJoin('req.contract', 'c')
               ->innerJoin('c.project', 'p')
               ->innerJoin('p.event', 'e')
               ->andWhere('e.id = :eventId')
               ->setParameter('eventId', $eventId);
        }

        // Compter le total
        $countQb = clone $qb;
        $total = (int) $countQb
            ->select('COUNT(DISTINCT u.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Récupérer les résultats paginés
        $items = $qb
            ->select('u')
            ->distinct()
            ->orderBy('u.firstName', 'ASC')
            ->addOrderBy('u.lastName', 'ASC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ];
    }
}

<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Project|null find($id, $lockMode = null, $lockVersion = null)
 * @method Project|null findOneBy(array $criteria, array $orderBy = null)
 * @method Project[]    findAll()
 * @method Project[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * Récupère les projets récents d'un utilisateur
     *
     * @param User $user L'utilisateur dont on veut les projets
     * @param int $limit Nombre maximum de projets à retourner
     * @return Project[]
     */
    public function findRecentByApplicant(User $user, int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.applicant = :user')
            ->setParameter('user', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre total de projets d'un utilisateur
     *
     * @param User $user L'utilisateur
     * @return int
     */
    public function countByApplicant(User $user): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.applicant = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère les projets où l'utilisateur a des contrats avec benefits
     *
     * @param User $user L'utilisateur prestataire
     * @param int $limit Nombre maximum de projets à retourner
     * @return Project[]
     */
    public function findByProviderWithContracts(User $user, int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.contracts', 'c')
            ->innerJoin('c.requests', 'r')
            ->where('r.provider = :user')
            ->andWhere('c.benefit IS NOT NULL')
            ->setParameter('user', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->distinct()
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre total de projets où l'utilisateur a des contrats
     *
     * @param User $user L'utilisateur prestataire
     * @return int
     */
    public function countByProviderWithContracts(User $user): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(DISTINCT p.id)')
            ->innerJoin('p.contracts', 'c')
            ->innerJoin('c.requests', 'r')
            ->where('r.provider = :user')
            ->andWhere('c.benefit IS NOT NULL')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Recherche de projets avec filtres avancés
     *
     * @param array $filters Filtres de recherche (query, eventId, page, limit)
     * @return array Tableau avec 'items' et 'total'
     */
    public function search(array $filters): array
    {
        $query = $filters['query'] ?? '';
        $eventId = $filters['eventId'] ?? null;
        $page = $filters['page'] ?? 1;
        $limit = $filters['limit'] ?? 20;
        $offset = ($page - 1) * $limit;

        // Construction de la requête principale
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.event', 'e')
            ->leftJoin('p.applicant', 'a')
            ->leftJoin('p.location', 'l');

        // Filtre par texte de recherche
        if (!empty($query)) {
            $qb->andWhere('
                LOWER(p.title) LIKE LOWER(:query) OR
                LOWER(p.description) LIKE LOWER(:query) OR
                LOWER(e.label) LIKE LOWER(:query) OR
                LOWER(a.firstName) LIKE LOWER(:query) OR
                LOWER(a.lastName) LIKE LOWER(:query)
            ')
            ->setParameter('query', '%' . $query . '%');
        }

        // Filtre par événement
        if ($eventId) {
            $qb->andWhere('e.id = :eventId')
               ->setParameter('eventId', $eventId);
        }

        // Compter le total
        $countQb = clone $qb;
        $total = (int) $countQb
            ->select('COUNT(DISTINCT p.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Récupérer les résultats paginés
        $items = $qb
            ->select('p', 'e', 'a')
            ->orderBy('p.startDate', 'DESC')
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

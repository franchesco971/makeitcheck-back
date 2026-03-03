<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class SearchController extends AbstractController
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private UserRepository $userRepository
    ) {
    }

    #[Route('/search', name: 'api_search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        $query = trim($request->query->get('q', ''));
        $eventId = $request->query->get('event');
        $type = $request->query->get('type', 'all'); // all, projects, providers
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, max(1, (int) $request->query->get('limit', 20)));

        // Validation basique
        if (strlen($query) < 2 && !$eventId) {
            return $this->json([
                'projects' => [],
                'providers' => [],
                'total' => 0,
                'message' => 'Veuillez saisir au moins 2 caractères ou sélectionner un événement'
            ]);
        }

        $filters = [
            'query' => $query,
            'eventId' => $eventId,
            'page' => $page,
            'limit' => $limit
        ];

        $results = [
            'projects' => [],
            'providers' => [],
            'total' => 0,
            'page' => $page,
            'limit' => $limit
        ];

        // Recherche de projets
        if ($type === 'all' || $type === 'projects') {
            $projectsData = $this->projectRepository->search($filters);
            $results['projects'] = $projectsData['items'];
            $results['total'] += $projectsData['total'];
        }

        // Recherche de prestataires
        if ($type === 'all' || $type === 'providers') {
            $providersData = $this->userRepository->searchProviders($filters);
            $results['providers'] = $providersData['items'];
            $results['total'] += $providersData['total'];
        }

        return $this->json($results, 200, [], [
            'groups' => ['search', 'get']
        ]);
    }

    #[Route('/search/suggestions', name: 'api_search_suggestions', methods: ['GET'])]
    public function suggestions(Request $request): JsonResponse
    {
        $query = trim($request->query->get('q', ''));
        
        if (strlen($query) < 2) {
            return $this->json([]);
        }

        // Retourner les 5 premiers résultats pour l'autocomplétion
        $filters = [
            'query' => $query,
            'limit' => 5
        ];

        $projectsData = $this->projectRepository->search($filters);
        $providersData = $this->userRepository->searchProviders($filters);

        $suggestions = [];

        // Formater les suggestions de projets
        foreach ($projectsData['items'] as $project) {
            $suggestions[] = [
                'type' => 'project',
                'id' => $project['id'],
                'label' => $project['title'],
                'subtitle' => $project['event']['label'] ?? null
            ];
        }

        // Formater les suggestions de prestataires
        foreach ($providersData['items'] as $provider) {
            $suggestions[] = [
                'type' => 'provider',
                'id' => $provider['id'],
                'label' => $provider['firstName'] . ' ' . $provider['lastName'],
                'subtitle' => $provider['email']
            ];
        }

        return $this->json($suggestions);
    }
}

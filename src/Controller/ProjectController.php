<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;

class ProjectController extends AbstractController
{
    #[Route('/api/projects/my-recent', name: 'api_my_recent_projects', methods: ['GET'])]
    public function getMyRecentProjects(
        #[CurrentUser] ?User $user,
        ProjectRepository $projectRepository,
        SerializerInterface $serializer,
        Request $request
    ): JsonResponse {
        if (!$user) {
            return new JsonResponse(['error' => 'User not authenticated'], 401);
        }

        $limit = $request->query->get('limit', 10);
        $limit = min(max((int)$limit, 1), 50);

        $projects = $projectRepository->findRecentByApplicant($user, $limit);
        $totalProjects = $projectRepository->countByApplicant($user);

        $data = $serializer->serialize($projects, 'json', [
            'groups' => ['project:get']
        ]);

        return new JsonResponse([
            'projects' => json_decode($data),
            'total' => $totalProjects,
            'limit' => $limit
        ]);
    }

    #[Route('/api/projects/my-contracts', name: 'api_my_contract_projects', methods: ['GET'])]
    public function getMyContractProjects(
        #[CurrentUser] ?User $user,
        ProjectRepository $projectRepository,
        SerializerInterface $serializer,
        Request $request
    ): JsonResponse {
        if (!$user) {
            return new JsonResponse(['error' => 'User not authenticated'], 401);
        }

        $limit = $request->query->get('limit', 10);
        $limit = min(max((int)$limit, 1), 50);

        $projects = $projectRepository->findByProviderWithContracts($user, $limit);
        $totalProjects = $projectRepository->countByProviderWithContracts($user);

        $data = $serializer->serialize($projects, 'json', [
            'groups' => ['project:get']
        ]);

        return new JsonResponse([
            'projects' => json_decode($data),
            'total' => $totalProjects,
            'limit' => $limit
        ]);
    }
}

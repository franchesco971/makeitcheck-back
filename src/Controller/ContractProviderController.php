<?php

namespace App\Controller;

use App\Entity\Contract;
use App\Entity\Request as EntityRequest;
use App\Repository\RateRepository;
use App\Repository\AvailabilityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContractProviderController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private RateRepository $rateRepository,
        private AvailabilityRepository $availabilityRepository
    ) {
    }

    #[Route('/api/contracts/{id}/available-providers', name: 'api_contract_available_providers', methods: ['GET'])]
    public function getAvailableProviders(int $id): JsonResponse
    {
        $contract = $this->entityManager->getRepository(Contract::class)->find($id);
        
        if (!$contract) {
            return $this->json(['error' => 'Contract not found'], Response::HTTP_NOT_FOUND);
        }

        $benefit = $contract->getBenefit();
        $project = $contract->getProject();

        if (!$benefit || !$project) {
            return $this->json(['error' => 'Invalid contract data'], Response::HTTP_BAD_REQUEST);
        }

        $rates = $this->rateRepository->findBy(['benefit' => $benefit]);
        
        // Get existing requests for this contract
        $existingRequests = $this->getExistingRequestsForContract($contract);
        
        $availableProviders = $this->buildProvidersData($rates, $project, $existingRequests);

        return $this->json([
            'contract' => $this->getContractData($contract, $benefit),
            'project' => $this->getProjectData($project),
            'providers' => $availableProviders,
            'totalProviders' => count($availableProviders),
            'availableCount' => count(array_filter($availableProviders, fn($p) => $p['isAvailable']))
        ]);
    }

    private function buildProvidersData(array $rates, $project, array $existingRequests = []): array
    {
        $providers = [];
        
        foreach ($rates as $rate) {
            $provider = $rate->getProvider();
            
            if (!$provider) {
                continue;
            }

            $isAvailable = $this->checkProviderAvailability(
                $provider->getId(),
                $project->getStartDate(),
                $project->getEndDate()
            );
            
            $hasExistingRequest = in_array($provider->getId(), $existingRequests);

            $providers[] = [
                'id' => $provider->getId(),
                'firstName' => $provider->getFirstName(),
                'lastName' => $provider->getLastName(),
                'email' => $provider->getEmail(),
                'phoneNumber' => $provider->getPhoneNumber(),
                'job' => $provider->getJob() ? [
                    'id' => $provider->getJob()->getId(),
                    'label' => $provider->getJob()->getLabel()
                ] : null,
                'rate' => [
                    'id' => $rate->getId(),
                    'hourRate' => $rate->getHourRate(),
                    'dayRate' => $rate->getDayRate(),
                ],
                'isAvailable' => $isAvailable,
                'hasExistingRequest' => $hasExistingRequest,
                'availabilityStatus' => $hasExistingRequest ? 'request_sent' : ($isAvailable ? 'available' : 'unavailable')
            ];
        }

        usort($providers, fn($a, $b) => $b['isAvailable'] <=> $a['isAvailable']);
        
        return $providers;
    }

    private function getExistingRequestsForContract(Contract $contract): array
    {
        $requests = $this->entityManager->getRepository(EntityRequest::class)
            ->createQueryBuilder('r')
            ->select('IDENTITY(r.provider) as providerId')
            ->where('r.contract = :contract')
            ->setParameter('contract', $contract)
            ->getQuery()
            ->getResult();

        return array_column($requests, 'providerId');
    }

    private function getContractData($contract, $benefit): array
    {
        return [
            'id' => $contract->getId(),
            'status' => $contract->getStatus(),
            'benefit' => [
                'id' => $benefit->getId(),
                'label' => $benefit->getLabel()
            ]
        ];
    }

    private function getProjectData($project): array
    {
        return [
            'id' => $project->getId(),
            'title' => $project->getTitle(),
            'startDate' => $project->getStartDate()?->format('Y-m-d'),
            'endDate' => $project->getEndDate()?->format('Y-m-d')
        ];
    }

    private function checkProviderAvailability(
        int $providerId,
        ?\DateTimeInterface $projectStartDate,
        ?\DateTimeInterface $projectEndDate
    ): bool {
        if (!$projectStartDate || !$projectEndDate) {
            return false;
        }

        $availabilities = $this->availabilityRepository->createQueryBuilder('a')
            ->where('a.user = :providerId')
            ->andWhere('a.startDate <= :projectEndDate')
            ->andWhere('a.endDate >= :projectStartDate')
            ->setParameter('providerId', $providerId)
            ->setParameter('projectStartDate', $projectStartDate)
            ->setParameter('projectEndDate', $projectEndDate)
            ->getQuery()
            ->getResult();

        if (empty($availabilities)) {
            return false;
        }

        foreach ($availabilities as $availability) {
            if ($availability->getStatus()->value !== 'available') {
                return false;
            }
        }

        return true;
    }
}

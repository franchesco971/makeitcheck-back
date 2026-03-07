<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Dto\ProjectInput;
use App\Entity\Contract;
use App\Entity\Location;
use App\Entity\Project;
use App\Enum\ContractStatus;
use App\Repository\BenefitRepository;
use App\Repository\EventRepository;
use App\Repository\FrenchDepartmentRepository;
use App\Repository\ModelContractRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

final class ProjectProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventRepository $eventRepository,
        private UserRepository $userRepository,
        private FrenchDepartmentRepository $departmentRepository,
        private BenefitRepository $benefitRepository,
        private ModelContractRepository $modelContractRepository,
        private Security $security,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?Project
    {
        // Si c'est une suppression
        if ($operation instanceof \ApiPlatform\Metadata\Delete) {
            $this->entityManager->remove($data);
            $this->entityManager->flush();
            return null;
        }

        // Si c'est un ProjectInput (POST ou PUT)
        if ($data instanceof ProjectInput) {
            // Vérifier si c'est une mise à jour (PUT)
            $isUpdate = $operation instanceof \ApiPlatform\Metadata\Put;
            
            if ($isUpdate && isset($uriVariables['id'])) {
                // Récupérer le projet existant
                $project = $this->entityManager->getRepository(Project::class)->find($uriVariables['id']);
                if (!$project) {
                    throw new \InvalidArgumentException('Project not found');
                }
                $this->updateProjectFromInput($project, $data);
                
                // Persister le projet
                $this->entityManager->persist($project);
                $this->entityManager->flush();
                
                // Créer des contrats uniquement pour les nouvelles prestations
                if (!empty($data->benefits)) {
                    $this->updateContractsForBenefits($project, $data->benefits);
                }
            } else {
                // Créer un nouveau projet
                $project = $this->createProjectFromInput($data);
                
                // Persister le projet
                $this->entityManager->persist($project);
                $this->entityManager->flush();
                
                // Créer les contrats pour toutes les prestations
                if (!empty($data->benefits)) {
                    $this->createContractsForBenefits($project, $data->benefits);
                }
            }
            
            return $project;
        }

        // Si c'est déjà un Project (cas de fallback)
        if ($data instanceof Project) {
            $this->entityManager->flush();
            return $data;
        }

        return $data;
    }

    private function createProjectFromInput(ProjectInput $input): Project
    {
        $project = new Project();

        // Récupérer l'événement
        if (!$input->event) {
            throw new \InvalidArgumentException('Event IRI is required');
        }
        $eventId = $this->extractIdFromIri($input->event);
        $event = $this->eventRepository->find($eventId);
        if (!$event) {
            throw new \InvalidArgumentException('Event not found');
        }

        // Récupérer l'applicant (utilisateur connecté ou depuis l'input)
        $applicant = null;
        if ($input->applicant) {
            $applicantId = $this->extractIdFromIri($input->applicant);
            $applicant = $this->userRepository->find($applicantId);
        } else {
            // Récupérer l'utilisateur connecté depuis le SecurityContext
            $applicant = $this->security->getUser();
        }
        
        if (!$applicant) {
            throw new \InvalidArgumentException('Applicant not found');
        }

        // Créer la location
        $location = $this->createLocation($input);

        // Remplir le projet
        $project->setTitle($input->title);
        $project->setEvent($event);
        $project->setApplicant($applicant);
        $project->setDescription($input->description);
        $project->setDeadlineDate(new \DateTime($input->deadlineDate));
        $project->setStartDate(new \DateTime($input->startDate));
        $project->setEndDate(new \DateTime($input->endDate));
        $project->setTransportFree($input->transportFree ?? false);
        $project->setLocation($location);

        // Définir le statut (par défaut DRAFT si non fourni)
        if (isset($input->status)) {
            $project->setStatus(\App\Enum\ProjectStatus::from($input->status));
        } else {
            $project->setStatus(\App\Enum\ProjectStatus::DRAFT);
        }

        return $project;
    }

    private function updateProjectFromInput(Project $project, ProjectInput $input): Project
    {
        // Mettre à jour l'événement si fourni
        if ($input->event) {
            $eventId = $this->extractIdFromIri($input->event);
            $event = $this->eventRepository->find($eventId);
            if ($event) {
                $project->setEvent($event);
            }
        }

        // Mettre à jour les informations de base
        if ($input->title) {
            $project->setTitle($input->title);
        }
        
        if ($input->description !== null) {
            $project->setDescription($input->description);
        }
        
        if ($input->deadlineDate) {
            $project->setDeadlineDate(new \DateTime($input->deadlineDate));
        }
        
        if ($input->startDate) {
            $project->setStartDate(new \DateTime($input->startDate));
        }
        
        if ($input->endDate) {
            $project->setEndDate(new \DateTime($input->endDate));
        }
        
        $project->setTransportFree($input->transportFree ?? false);

        // Mettre à jour la location
        if ($input->location) {
            $location = $project->getLocation();
            if (!$location) {
                $location = $this->createLocation($input);
                $project->setLocation($location);
            } else {
                // Mettre à jour la location existante
                $location->setAddress($input->location->address ?? null);
                $location->setCity($input->location->city ?? null);
                $location->setCountry($input->location->country ?? 'France');
                $location->setZipcode($input->location->zipCode ?? null);

                if ($input->location->frenchDepartment) {
                    $departmentId = $this->extractIdFromIri($input->location->frenchDepartment);
                    $department = $this->departmentRepository->find($departmentId);
                    if ($department) {
                        $location->setFrenchDepartment($department);
                    }
                }
            }
        }

        // Mettre à jour le statut si fourni
        if (isset($input->status)) {
            $project->setStatus(\App\Enum\ProjectStatus::from($input->status));
        }

        return $project;
    }

    private function createLocation(ProjectInput $input): Location
    {
        $location = new Location();

        if ($input->location) {
            $location->setAddress($input->location->address ?? null);
            $location->setCity($input->location->city ?? null);
            $location->setCountry($input->location->country ?? 'France');
            $location->setZipcode($input->location->zipCode ?? null);

            if ($input->location->frenchDepartment) {
                $departmentId = $this->extractIdFromIri($input->location->frenchDepartment);
                $department = $this->departmentRepository->find($departmentId);
                if ($department) {
                    $location->setFrenchDepartment($department);
                }
            }
        }

        $this->entityManager->persist($location);

        return $location;
    }

    private function createContractsForBenefits(Project $project, array $benefitIris): void
    {
        // Récupérer le modèle de contrat par défaut
        $defaultModel = $this->modelContractRepository->find(1);
        if (!$defaultModel) {
            // Si pas de modèle par défaut, on ne crée pas de contrats
            return;
        }

        foreach ($benefitIris as $benefitIri) {
            // Gérer les deux formats possibles
            if (is_array($benefitIri) && isset($benefitIri['iri'])) {
                // Ancien format avec structure complexe
                $iri = $benefitIri['iri'];
                $benefitId = $this->extractIdFromIri($iri);
            } elseif (is_string($benefitIri)) {
                // Nouveau format simple (juste l'IRI)
                $benefitId = $this->extractIdFromIri($benefitIri);
            } else {
                continue;
            }

            $benefit = $this->benefitRepository->find($benefitId);
            if (!$benefit) {
                continue;
            }

            // Créer le contrat
            $contract = new Contract();
            $contract->setBenefit($benefit);
            $contract->setProject($project);
            $contract->setContractDate(new \DateTime());
            $contract->setModelContract($defaultModel);
            $contract->setStatus(ContractStatus::UNSIGNED);

            $this->entityManager->persist($contract);
        }

        $this->entityManager->flush();
    }

    private function updateContractsForBenefits(Project $project, array $benefitIris): void
    {
        // Récupérer les IDs des prestations existantes dans les contrats du projet
        $existingBenefitIds = [];
        foreach ($project->getContracts() as $contract) {
            if ($contract->getBenefit()) {
                $existingBenefitIds[] = $contract->getBenefit()->getId();
            }
        }

        // Récupérer le modèle de contrat par défaut (le premier disponible)
        $defaultModel = $this->modelContractRepository->find(1);
        if (!$defaultModel) {
            // Si l'ID 1 n'existe pas, prendre le premier modèle disponible
            $allModels = $this->modelContractRepository->findAll();
            if (empty($allModels)) {
                return;
            }
            $defaultModel = $allModels[0];
        }

        // Parcourir les nouvelles prestations
        foreach ($benefitIris as $benefitIri) {
            // Extraire l'ID de la prestation
            if (is_array($benefitIri) && isset($benefitIri['iri'])) {
                $iri = $benefitIri['iri'];
                $benefitId = $this->extractIdFromIri($iri);
            } elseif (is_string($benefitIri)) {
                $benefitId = $this->extractIdFromIri($benefitIri);
            } else {
                continue;
            }

            // Si la prestation existe déjà dans un contrat, on ne crée pas de nouveau contrat
            if (in_array($benefitId, $existingBenefitIds)) {
                continue;
            }

            // Récupérer la prestation
            $benefit = $this->benefitRepository->find($benefitId);
            if (!$benefit) {
                continue;
            }

            // Créer un nouveau contrat pour cette nouvelle prestation
            $contract = new Contract();
            $contract->setBenefit($benefit);
            $contract->setProject($project);
            $contract->setContractDate(new \DateTime());
            $contract->setModelContract($defaultModel);
            $contract->setStatus(ContractStatus::UNSIGNED);

            $this->entityManager->persist($contract);
        }

        $this->entityManager->flush();
    }

    private function extractIdFromIri(string $iri): int
    {
        // Extraire l'ID depuis l'IRI (ex: "/api/events/1" -> 1)
        $parts = explode('/', $iri);
        return (int) end($parts);
    }
}

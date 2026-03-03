<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Request;
use App\Enum\RequestStatus;
use Doctrine\ORM\EntityManagerInterface;

class RequestUpdateProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function process($data, Operation $operation, array $uriVariables = [], array $context = []): Request
    {
        // $data est l'entité Request avec les modifications
        // Seuls les champs dans le groupe 'request:update' seront modifiés
        
        // Récupérer l'entité originale depuis la base de données
        $requestId = $uriVariables['id'] ?? $data->getId();
        $originalRequest = $this->entityManager->getRepository(Request::class)->find($requestId);
        
        if (!$originalRequest) {
            throw new \RuntimeException('Request not found');
        }

        // Mettre à jour uniquement les champs autorisés
        // On vérifie que $data a bien un requestStatus défini
        $newStatus = $data->getRequestStatus();
        if ($newStatus !== null && $newStatus !== $originalRequest->getRequestStatus()) {
            $originalRequest->setRequestStatus($newStatus);
            
            // Si la demande est acceptée ou refusée, mettre à jour la date de confirmation
            if ($newStatus === RequestStatus::ACCEPTED || $newStatus === RequestStatus::REJECTED) {
                $originalRequest->setConfirmationDate(new \DateTime());
            }
        }

        $this->entityManager->flush();

        return $originalRequest;
    }
}

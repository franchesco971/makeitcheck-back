<?php

namespace App\Event;

use App\Entity\Contract;
use App\Entity\Request;
use App\Enum\ContractStatus;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;

#[AsDoctrineListener(event: Events::postPersist)]
class RequestCreatedListener
{
    public function postPersist(PostPersistEventArgs $args): void
    {
        $entity = $args->getObject();

        // Vérifier si c'est une Request
        if (!$entity instanceof Request) {
            return;
        }

        $contract = $entity->getContract();

        // Si le contrat est UNSIGNED (2), passer à PENDING (3)
        if ($contract && $contract->getStatus() === ContractStatus::UNSIGNED) {
            $contract->setStatus(ContractStatus::PENDING);

            $entityManager = $args->getObjectManager();
            $entityManager->persist($contract);
            $entityManager->flush();
        }
    }
}

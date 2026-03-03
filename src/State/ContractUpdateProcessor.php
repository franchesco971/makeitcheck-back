<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Dto\ContractUpdateInput;
use App\Entity\Contract;
use App\Entity\VatRate;
use App\Enum\ContractStatus;
use Doctrine\ORM\EntityManagerInterface;

final class ContractUpdateProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Contract
    {
        // Récupérer le contrat existant
        $contract = $this->entityManager->getRepository(Contract::class)->find($uriVariables['id']);

        if (!$contract) {
            throw new \RuntimeException('Contrat non trouvé');
        }

        // Vérifier que c'est bien un ContractUpdateInput
        if (!$data instanceof ContractUpdateInput) {
            throw new \InvalidArgumentException('Les données doivent être de type ContractUpdateInput');
        }

        // Valider qu'au moins un des deux tarifs est fourni
        $hasHourRate = $data->hourRate !== null && $data->hourRate > 0;
        $hasDailyRate = $data->dailyRate !== null && $data->dailyRate > 0;
        
        if (!$hasHourRate && !$hasDailyRate) {
            throw new \InvalidArgumentException('Au moins un tarif (horaire ou journalier) doit être fourni');
        }

        // Mettre à jour les champs
        $contract->setTitle($data->title);
        $contract->setDescription($data->description);
        $contract->setHourRate($data->hourRate);
        $contract->setDailyRate($data->dailyRate);
        
        // Convertir les dates string en DateTime
        if ($data->startDate) {
            $contract->setStartDate(new \DateTime($data->startDate));
        }
        if ($data->endDate) {
            $contract->setEndDate(new \DateTime($data->endDate));
        }

        // Mettre à jour le taux de TVA
        if ($data->vatRateId) {
            $vatRate = $this->entityManager->getRepository(VatRate::class)->find($data->vatRateId);
            if ($vatRate) {
                $contract->setVatRate($vatRate);
            }
        }

        // Si tous les champs obligatoires sont remplis, passer le contrat en SIGNED
        if ($this->areAllFieldsFilled($contract)) {
            $contract->setStatus(ContractStatus::SIGNED);
        }

        $this->entityManager->persist($contract);
        $this->entityManager->flush();

        return $contract;
    }

    private function areAllFieldsFilled(Contract $contract): bool
    {
        $hasValidRate = ($contract->getHourRate() !== null && $contract->getHourRate() > 0)
            || ($contract->getDailyRate() !== null && $contract->getDailyRate() > 0);

        return $contract->getTitle() !== null
            && $contract->getDescription() !== null
            && $hasValidRate
            && $contract->getStartDate() !== null
            && $contract->getEndDate() !== null
            && $contract->getVatRate() !== null;
    }
}

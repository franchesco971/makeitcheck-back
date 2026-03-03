<?php

namespace App\Dto;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class ContractUpdateInput
{
    #[Assert\NotBlank(message: 'Le titre est obligatoire')]
    #[Assert\Length(max: 255)]
    #[Groups(['contract:update'])]
    public ?string $title = null;

    #[Assert\NotBlank(message: 'La description est obligatoire')]
    #[Groups(['contract:update'])]
    public ?string $description = null;

    #[Groups(['contract:update'])]
    public ?float $hourRate = null;

    #[Groups(['contract:update'])]
    public ?float $dailyRate = null;

    #[Assert\NotBlank(message: 'La date de début est obligatoire')]
    #[Groups(['contract:update'])]
    public ?string $startDate = null;

    #[Assert\NotBlank(message: 'La date de fin est obligatoire')]
    #[Groups(['contract:update'])]
    public ?string $endDate = null;

    #[Assert\NotBlank(message: 'Le taux de TVA est obligatoire')]
    #[Groups(['contract:update'])]
    public ?int $vatRateId = null;
}

<?php 

namespace App\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

final class ProjectInput
{
    #[Groups(['project:post'])]
    public ?LocationInput $location = null;

    #[Groups(['project:post'])]
    public string $deadlineDate;

    #[Groups(['project:post'])]
    public string $startDate;

    #[Groups(['project:post'])]
    public string $endDate;

    #[Groups(['project:post'])]
    public ?string $applicant = null;

    #[Groups(['project:post'])]
    public ?string $event = null;

    #[Groups(['project:post'])]
    public ?string $description = null;

    #[Groups(['project:post'])]
    public ?bool $transportFree = false;

    #[Groups(['project:post'])]
    public ?string $title = null;

    #[Groups(['project:post'])]
    public ?array $benefits = [];

    #[Groups(['project:post'])]
    public ?int $status = null;
    
}
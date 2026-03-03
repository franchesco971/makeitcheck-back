<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Enum\AvailabilityStatus;
use App\Repository\AvailabilityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AvailabilityRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['availability:read']]
        ),
        new Get(
            normalizationContext: ['groups' => ['availability:read']]
        ),
        new Post(
            denormalizationContext: ['groups' => ['availability:write']],
            normalizationContext: ['groups' => ['availability:read']]
        ),
        new Put(
            denormalizationContext: ['groups' => ['availability:write']],
            normalizationContext: ['groups' => ['availability:read']]
        ),
        new Delete()
    ]
)]
#[ApiFilter(SearchFilter::class, properties: ['user' => 'exact'])]
class Availability
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['availability:read', 'user:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'availabilities')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['availability:read', 'availability:write'])]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['availability:read', 'availability:write', 'user:read'])]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['availability:read', 'availability:write', 'user:read'])]
    private ?\DateTimeInterface $endDate = null;

    #[ORM\Column(type: Types::STRING, length: 20, enumType: AvailabilityStatus::class)]
    #[Groups(['availability:read', 'availability:write', 'user:read'])]
    private ?AvailabilityStatus $status = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['availability:read', 'availability:write', 'user:read'])]
    private ?string $notes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeInterface $endDate): static
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getStatus(): ?AvailabilityStatus
    {
        return $this->status;
    }

    public function setStatus(AvailabilityStatus $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;
        return $this;
    }
}

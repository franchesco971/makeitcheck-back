<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Repository\RequestRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiFilter(SearchFilter::class, properties: ['contract.id' => 'exact'])]
#[ApiResource(
    operations: [
        new \ApiPlatform\Metadata\GetCollection(normalizationContext: ['groups' => ['contract:get']]),
        new \ApiPlatform\Metadata\Post(),
        new \ApiPlatform\Metadata\Get(normalizationContext: ['groups' => ['contract:get']]),
        new \ApiPlatform\Metadata\Put(),
        new \ApiPlatform\Metadata\Delete()
    ]
)]
#[ORM\Entity(repositoryClass: RequestRepository::class)]
class Request
{
    public const SUBMITTED = 1;
    public const ACCEPTED = 2;
    public const REJECTED = 3;
    
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['contract:get'])]
    private $id;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['contract:get'])]
    private $requestDate;

    #[ORM\Column(type: 'integer')]
    #[Groups(['contract:get'])]
    private $requestStatus;

    #[ORM\ManyToOne(targetEntity: Contract::class, inversedBy: "requests")]
    #[ORM\JoinColumn(nullable: false)]
    private $contract;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "requests")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['contract:get'])]
    private $provider;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private $confirmationDate;

    public function __construct() {
        $this->requestDate = new \DateTime();
        $this->requestStatus = self::SUBMITTED;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequestDate(): ?\DateTimeInterface
    {
        return $this->requestDate;
    }

    public function setRequestDate(\DateTimeInterface $requestDate): self
    {
        $this->requestDate = $requestDate;

        return $this;
    }

    public function getRequestStatus(): ?int
    {
        return $this->requestStatus;
    }

    public function setRequestStatus(int $requestStatus): self
    {
        $this->requestStatus = $requestStatus;

        return $this;
    }

    public function getContract(): ?Contract
    {
        return $this->contract;
    }

    public function setContract(?Contract $contract): self
    {
        $this->contract = $contract;

        return $this;
    }

    public function getProvider(): ?User
    {
        return $this->provider;
    }

    public function setProvider(?User $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    public function getConfirmationDate(): ?\DateTimeInterface
    {
        return $this->confirmationDate;
    }

    public function setConfirmationDate(?\DateTimeInterface $confirmationDate): self
    {
        $this->confirmationDate = $confirmationDate;

        return $this;
    }
}

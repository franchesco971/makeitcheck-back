<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Enum\RequestStatus;
use App\Repository\RequestRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiFilter(SearchFilter::class, properties: ['contract.id' => 'exact', 'provider.id' => 'exact'])]
#[ApiResource(
    operations: [
        new \ApiPlatform\Metadata\GetCollection(normalizationContext: ['groups' => ['request:read']]),
        new \ApiPlatform\Metadata\Post(denormalizationContext: ['groups' => ['request:write']]),
        new \ApiPlatform\Metadata\Get(normalizationContext: ['groups' => ['request:read']]),
        new \ApiPlatform\Metadata\Put(
            denormalizationContext: ['groups' => ['request:update']],
            processor: \App\State\RequestUpdateProcessor::class
        ),
        new \ApiPlatform\Metadata\Delete()
    ]
)]
#[ORM\Entity(repositoryClass: RequestRepository::class)]
class Request
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['contract:get', 'request:read'])]
    private $id;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['contract:get', 'request:read'])]
    private $requestDate;

    #[ORM\Column(type: 'integer', enumType: RequestStatus::class)]
    #[Groups(['contract:get', 'request:read', 'request:write', 'request:update'])]
    private RequestStatus $requestStatus;

    #[ORM\ManyToOne(targetEntity: Contract::class, inversedBy: "requests")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['contract:get', 'request:read', 'request:write'])]
    private $contract;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "requests")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['contract:get', 'request:read', 'request:write'])]
    private $provider;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['contract:get', 'request:read', 'request:update'])]
    private $confirmationDate;

    public function __construct() {
        $this->requestDate = new \DateTime();
        $this->requestStatus = RequestStatus::SUBMITTED;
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

    public function getRequestStatus(): ?RequestStatus
    {
        return $this->requestStatus;
    }

    public function setRequestStatus(RequestStatus $requestStatus): self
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

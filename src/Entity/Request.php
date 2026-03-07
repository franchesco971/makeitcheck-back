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
        new \ApiPlatform\Metadata\Delete(),
        new \ApiPlatform\Metadata\Post(
            uriTemplate: '/requests/{id}/send-for-signature',
            controller: \App\Controller\SignatureController::class . '::sendForSignature',
            read: false,
            deserialize: false
        )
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

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['request:read'])]
    private ?string $yousignSignatureRequestId = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['request:read'])]
    private ?string $yousignDocumentId = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    #[Groups(['request:read'])]
    private ?string $yousignStatus = null;

    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    #[Groups(['request:read'])]
    private ?string $signedDocumentUrl = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['request:read'])]
    private ?\DateTimeInterface $signedAt = null;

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

    public function getYousignSignatureRequestId(): ?string
    {
        return $this->yousignSignatureRequestId;
    }

    public function setYousignSignatureRequestId(?string $yousignSignatureRequestId): self
    {
        $this->yousignSignatureRequestId = $yousignSignatureRequestId;

        return $this;
    }

    public function getYousignDocumentId(): ?string
    {
        return $this->yousignDocumentId;
    }

    public function setYousignDocumentId(?string $yousignDocumentId): self
    {
        $this->yousignDocumentId = $yousignDocumentId;

        return $this;
    }

    public function getYousignStatus(): ?string
    {
        return $this->yousignStatus;
    }

    public function setYousignStatus(?string $yousignStatus): self
    {
        $this->yousignStatus = $yousignStatus;

        return $this;
    }

    public function getSignedDocumentUrl(): ?string
    {
        return $this->signedDocumentUrl;
    }

    public function setSignedDocumentUrl(?string $signedDocumentUrl): self
    {
        $this->signedDocumentUrl = $signedDocumentUrl;

        return $this;
    }

    public function getSignedAt(): ?\DateTimeInterface
    {
        return $this->signedAt;
    }

    public function setSignedAt(?\DateTimeInterface $signedAt): self
    {
        $this->signedAt = $signedAt;

        return $this;
    }
}

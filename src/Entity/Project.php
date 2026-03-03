<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use App\Enum\ProjectStatus;
use App\Repository\ProjectRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Dto\ProjectInput;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Attribute\MaxDepth;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: ProjectRepository::class)]
#[ApiResource(
    operations: [
        new \ApiPlatform\Metadata\GetCollection(normalizationContext: ['groups' => ['project:get']]),
        new \ApiPlatform\Metadata\Post(
            normalizationContext: ['groups' => ['project:get']],
            denormalizationContext: ['groups' => ['project:post']],
            input: ProjectInput::class,
            processor: \App\State\ProjectProcessor::class
        ),
        new \ApiPlatform\Metadata\Get(
            normalizationContext: ['groups' => ['project:get']],
            denormalizationContext: ['groups' => ['project:get']]
        ),
        new \ApiPlatform\Metadata\Put(
            normalizationContext: ['groups' => ['project:get']],
            denormalizationContext: ['groups' => ['project:post']],
            input: ProjectInput::class,
            processor: \App\State\ProjectProcessor::class
        ),
        new \ApiPlatform\Metadata\Delete()
    ]
)]
#[ORM\Table(name: "project")]
#[ApiFilter(\ApiPlatform\Doctrine\Orm\Filter\SearchFilter::class, properties: ['title' => 'partial', 'applicant.id' => 'exact'])]
#[ApiFilter(\ApiPlatform\Serializer\Filter\GroupFilter::class)]
class Project
{
    #[ORM\Column(type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['get', 'project:get', 'search', 'contract:detail', 'contract:get','request:read'])]
    private $id;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['project:get', 'project:post', 'contract:detail'])]
    #[Assert\NotNull]
    private $deadlineDate;

    #[ORM\Column(type: 'integer', enumType: ProjectStatus::class)]
    #[Groups(['get', 'project:get'])]
    private ProjectStatus $status;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['project:get'])]
    private $updatedAt;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['project:get'])]
    private $createdAt;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['get', 'project:get', 'project:post', 'contract:get'])]
    #[Assert\NotNull]
    private $startDate;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['get', 'project:get', 'project:post', 'contract:get'])]
    #[Assert\NotNull]
    private $endDate;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "projects")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['project:get', 'project:post', 'contract:get'])]
    #[MaxDepth(1)]
    private $applicant;

    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: "projects")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get', 'project:get', 'search', 'project:post'])]
    #[MaxDepth(1)]
    private $event;

    #[ORM\Column(type: 'text')]
    #[Groups(['project:get', 'project:post'])]
    #[Assert\NotNull]
    private $description;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['project:get', 'project:post'])]
    private $transportFree = false;

    // /**
    //  * @ORM\Column(type="string", length=255)
    //  */
    // private $country;

    // /**
    //  * @ORM\Column(type="string", length=255)
    //  */
    // private $zipcode;

    // /**
    //  * @ORM\Column(type="string", length=255)
    //  */
    // private $city;

    // /**
    //  * @ORM\Column(type="string", length=255, nullable=true)
    //  */
    // private $address;

    // /**
    //  * @ORM\ManyToOne(targetEntity=FrenchDepartment::class, inversedBy="projects")
    //  */
    // private $frenchDepartment;

    #[ORM\ManyToOne(targetEntity: Location::class, inversedBy: 'projects', cascade: ['persist'])]
    #[Groups(['project:get', 'project:post', 'Location:post'])]
    private $location;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['project:get', 'search', 'project:post', 'contract:detail', 'contract:get', 'request:read'])]
    #[Assert\NotNull]
    private $title;

    #[ORM\OneToMany(targetEntity: Contract::class, mappedBy: "project")]
    #[Groups(['project:get'])]
    private $contracts;

    public function __construct() {
        $this->status = ProjectStatus::DRAFT;
        $this->transportFree = false;
        $this->contracts = new \Doctrine\Common\Collections\ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDeadlineDate(): ?\DateTimeInterface
    {
        return $this->deadlineDate;
    }

    public function setDeadlineDate(\DateTimeInterface $deadlineDate): self
    {
        $this->deadlineDate = $deadlineDate;

        return $this;
    }

    public function getStatus(): ?ProjectStatus
    {
        return $this->status;
    }

    public function setStatus(ProjectStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getApplicant(): ?User
    {
        return $this->applicant;
    }

    public function setApplicant(?User $applicant): self
    {
        $this->applicant = $applicant;

        return $this;
    }

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setEvent(?Event $event): self
    {
        $this->event = $event;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getTransportFree(): ?bool
    {
        return $this->transportFree;
    }

    public function setTransportFree(bool $transportFree): self
    {
        $this->transportFree = $transportFree;

        return $this;
    }

    // public function getCountry(): ?string
    // {
    //     return $this->country;
    // }

    // public function setCountry(string $country): self
    // {
    //     $this->country = $country;

    //     return $this;
    // }

    // public function getZipcode(): ?string
    // {
    //     return $this->zipcode;
    // }

    // public function setZipcode(string $zipcode): self
    // {
    //     $this->zipcode = $zipcode;

    //     return $this;
    // }

    // public function getCity(): ?string
    // {
    //     return $this->city;
    // }

    // public function setCity(string $city): self
    // {
    //     $this->city = $city;

    //     return $this;
    // }

    // public function getAddress(): ?string
    // {
    //     return $this->address;
    // }

    // public function setAddress(string $address): self
    // {
    //     $this->address = $address;

    //     return $this;
    // }

    // public function getFrenchDepartment(): ?FrenchDepartment
    // {
    //     return $this->frenchDepartment;
    // }

    // public function setFrenchDepartment(?FrenchDepartment $frenchDepartment): self
    // {
    //     $this->frenchDepartment = $frenchDepartment;

    //     return $this;
    // }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): self
    {
        $this->location = $location;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return Collection|Contract[]
     */
    public function getContracts(): Collection
    {
        return $this->contracts;
    }

    public function addContract(Contract $contract): self
    {
        if (!$this->contracts->contains($contract)) {
            $this->contracts[] = $contract;
            $contract->setProject($this);
        }

        return $this;
    }

    public function removeContract(Contract $contract): self
    {
        $this->contracts->removeElement($contract);

        return $this;
    }
}

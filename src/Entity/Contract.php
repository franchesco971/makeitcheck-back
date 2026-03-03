<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Dto\ContractUpdateInput;
use App\Enum\ContractStatus;
use App\Repository\ContractRepository;
use App\State\ContractUpdateProcessor;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;

#[ApiFilter(SearchFilter::class, properties: ['project.id' => 'exact'])]
#[ApiResource(
    operations: [
    new Get(normalizationContext: ['groups' => ['contract:get']]),
    new Post(),
    new GetCollection(normalizationContext: ['groups' => ['contract:get']]), 
    new Delete(), 
    new Put(),
    new Get(routeName:'detail', normalizationContext: ['groups' => ['contract:get', 'contract:detail']], uriTemplate:'/contracts/detail/{id}'),
    new Put(
        uriTemplate: '/contracts/{id}/complete',
        input: ContractUpdateInput::class,
        processor: ContractUpdateProcessor::class,
        normalizationContext: ['groups' => ['contract:get', 'contract:detail']],
        denormalizationContext: ['groups' => ['contract:update']]
    ),
]
)]
#[ORM\Entity(repositoryClass: ContractRepository::class)]
class Contract
{
    #[Orm\Column(type: 'integer')]
    #[Orm\Id]
    #[Orm\GeneratedValue]
    #[Groups(['project:get', 'contract:get', 'request:read'])]
    private $id;

    #[Groups(['project:get', 'contract:get'])]
    #[Orm\Column(type: 'integer', enumType: ContractStatus::class)]
    private ContractStatus $status;

    #[Orm\Column(type: 'float', nullable: true)]
    private $score;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private $contractDate;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['contract:get'])]
    private $createdAt;

    #[ORM\ManyToOne(targetEntity: ModelContract::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private $modelContract;

    #[Groups(['contract:detail', 'contract:get', 'request:read'])]
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'contracts')]
    #[ORM\JoinColumn(nullable: false)]
    private $project;

    #[ORM\ManyToOne(targetEntity: Benefit::class, inversedBy: 'contracts')]
    #[Groups(['project:get', 'contract:get', 'request:read'])]
    private $benefit;

    #[ORM\OneToMany(targetEntity: Request::class, mappedBy: "contract", orphanRemoval: true)]
    #[Groups(['contract:detail'])]
    private $requests;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?string $description = null;

    #[ORM\Column(type: 'float', nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?float $hourRate = null;

    #[ORM\Column(type: 'float', nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?float $dailyRate = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?\DateTimeInterface $endDate = null;

    #[ORM\ManyToOne(targetEntity: VatRate::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['contract:get', 'contract:detail'])]
    private ?VatRate $vatRate = null;

    public function __construct()
    {
        $this->requests = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?ContractStatus
    {
        return $this->status;
    }

    public function setStatus(ContractStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(?float $score): self
    {
        $this->score = $score;

        return $this;
    }

    public function getContractDate(): ?\DateTimeInterface
    {
        return $this->contractDate;
    }

    public function setContractDate(?\DateTimeInterface $contractDate): self
    {
        $this->contractDate = $contractDate;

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

    public function getModelContract(): ?ModelContract
    {
        return $this->modelContract;
    }

    public function setModelContract(ModelContract $modelContract): self
    {
        $this->modelContract = $modelContract;

        return $this;
    }

    public function getProject(): Project
    {
        return $this->project;
    }

    public function setProject(Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function getBenefit(): ?Benefit
    {
        return $this->benefit;
    }

    public function setBenefit(?Benefit $benefit): self
    {
        $this->benefit = $benefit;

        return $this;
    }

    /**
     * @return Collection|Request[]
     */
    public function getRequests(): Collection
    {
        return $this->requests;
    }

    public function addRequest(Request $request): self
    {
        if (!$this->requests->contains($request)) {
            $this->requests[] = $request;
            $request->setContract($this);
        }

        return $this;
    }

    public function removeRequest(Request $request): self
    {
        if ($this->requests->removeElement($request)) {
            // set the owning side to null (unless already changed)
            if ($request->getContract() === $this) {
                $request->setContract(null);
            }
        }

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getHourRate(): ?float
    {
        return $this->hourRate;
    }

    public function setHourRate(?float $hourRate): self
    {
        $this->hourRate = $hourRate;

        return $this;
    }

    public function getDailyRate(): ?float
    {
        return $this->dailyRate;
    }

    public function setDailyRate(?float $dailyRate): self
    {
        $this->dailyRate = $dailyRate;

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getVatRate(): ?VatRate
    {
        return $this->vatRate;
    }

    public function setVatRate(?VatRate $vatRate): self
    {
        $this->vatRate = $vatRate;

        return $this;
    }
}

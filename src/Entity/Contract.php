<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Repository\ContractRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;

#[ApiFilter(SearchFilter::class, properties: ['project.id' => 'exact'])]
#[ApiResource(operations: [
    new Get(normalizationContext: ['groups' => ['contract:get']]),new Post(),
    new GetCollection(normalizationContext: ['groups' => ['contract:get']]), new Delete(), new Put(),
    new Get(routeName:'detail',normalizationContext: ['groups' => ['contract:get', 'contract:detail']], uriTemplate:'/contracts/detail/{id}'),
]
)]
#[ORM\Entity(repositoryClass: ContractRepository::class)]
class Contract
{
    public const SIGNED = 1;
    public const UNSIGNED = 2;

    #[Orm\Column(type: 'integer')]
    #[Orm\Id]
    #[Orm\GeneratedValue]
    #[Groups(['project:get', 'contract:get'])]
    private $id;

    #[Groups(['project:get', 'contract:get'])]
    #[Orm\Column(type: 'integer')]
    private $status;

    #[Orm\Column(type: 'float', nullable: true)]
    private $score;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private $contractDate;


    #[ORM\ManyToOne(targetEntity: ModelContract::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private $modelContract;

    #[Groups(['contract:detail'])]
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'contracts')]
    #[ORM\JoinColumn(nullable: false)]
    private $project;

    #[ORM\ManyToOne(targetEntity: Benefit::class, inversedBy: 'contracts')]
    #[Groups(['project:get', 'contract:get'])]
    private $benefit;

    #[ORM\OneToMany(targetEntity: Request::class, mappedBy: "contract", orphanRemoval: true)]
    #[Groups(['contract:detail'])]
    private $requests;

    public function __construct()
    {
        $this->requests = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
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
}

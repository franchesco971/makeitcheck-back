<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\BenefitRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource]
#[ORM\Entity(repositoryClass: BenefitRepository::class)]
class Benefit
{
    #[ORM\Column(type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['project:get', 'get', 'contract:get', 'rate:read', 'request:read'])]
    private $id;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['project:get', 'get', 'contract:get', 'rate:read', 'request:read'])]
    private $label;

    #[ORM\OneToMany(targetEntity: Contract::class, mappedBy: 'benefit')]
    private $contracts;

    #[ORM\OneToMany(targetEntity: Rate::class, mappedBy: 'benefit')]
    private $rates;

    public function __construct()
    {
        $this->contracts = new ArrayCollection();
        $this->rates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): self
    {
        $this->label = $label;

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
            $contract->setBenefit($this);
        }

        return $this;
    }

    public function removeContract(Contract $contract): self
    {
        if ($this->contracts->removeElement($contract)) {
            // set the owning side to null (unless already changed)
            if ($contract->getBenefit() === $this) {
                $contract->setBenefit(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Rate[]
     */
    public function getRates(): Collection
    {
        return $this->rates;
    }

    public function addRate(Rate $rate): self
    {
        if (!$this->rates->contains($rate)) {
            $this->rates[] = $rate;
            $rate->setBenefit($this);
        }

        return $this;
    }

    public function removeRate(Rate $rate): self
    {
        if ($this->rates->removeElement($rate)) {
            // set the owning side to null (unless already changed)
            if ($rate->getBenefit() === $this) {
                $rate->setBenefit(null);
            }
        }

        return $this;
    }
}

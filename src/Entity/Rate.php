<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;

#[ORM\Entity(repositoryClass: \App\Repository\RateRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(normalizationContext: ['groups' => ['rate:read']]),
        new Get(normalizationContext: ['groups' => ['rate:read']]),
        new Post(denormalizationContext: ['groups' => ['rate:write']]),
        new Put(denormalizationContext: ['groups' => ['rate:write']]),
        new Delete()
    ]
)]
class Rate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['get', 'rate:read'])]
    private $id;

    #[ORM\Column(type: 'float')]
    #[Groups(['get', 'rate:read', 'rate:write'])]
    private $hourRate;

    #[ORM\Column(type: 'float')]
    #[Groups(['get', 'rate:read', 'rate:write'])]
    private $dayRate;

    #[ORM\Column(type: 'datetime')]
    private $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private $updatedAt;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "rates")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['rate:write'])]
    private $provider;

    #[ORM\ManyToOne(targetEntity: Benefit::class, inversedBy: "rates")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get', 'rate:read', 'rate:write'])]
    private $benefit;

    #[ORM\ManyToMany(targetEntity: Location::class, mappedBy: "rates")]
    private $locations;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->locations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHourRate(): ?float
    {
        return $this->hourRate;
    }

    public function setHourRate(float $hourRate): self
    {
        $this->hourRate = $hourRate;

        return $this;
    }

    public function getDayRate(): ?float
    {
        return $this->dayRate;
    }

    public function setDayRate(float $dayRate): self
    {
        $this->dayRate = $dayRate;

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

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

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
     * @return Collection|Location[]
     */
    public function getLocations(): Collection
    {
        return $this->locations;
    }

    public function addLocation(Location $location): self
    {
        if (!$this->locations->contains($location)) {
            $this->locations[] = $location;
            $location->addRate($this);
        }

        return $this;
    }

    public function removeLocation(Location $location): self
    {
        if ($this->locations->removeElement($location)) {
            $location->removeRate($this);
        }

        return $this;
    }
}

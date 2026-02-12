<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\LocationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Serializer\Filter\GroupFilter;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ApiResource(
 *      collectionOperations={
 *          "post",
 *          "get"
 *      },
 *      itemOperations={
 *          "delete",
 *          "put",
 *          "get"
 *      }
 * )
 * @ApiFilter(GroupFilter::class)
 * @ORM\Entity(repositoryClass=LocationRepository::class)
 */
#[ORM\Entity(repositoryClass: LocationRepository::class)]
#[ApiResource(
    operations: [
        new \ApiPlatform\Metadata\Get(),
        new \ApiPlatform\Metadata\Post(),
        new \ApiPlatform\Metadata\Delete(),
        new \ApiPlatform\Metadata\Put(),
        new \ApiPlatform\Metadata\GetCollection()
    ]
)]
#[ApiFilter(GroupFilter::class)]
class Location
{
    #[ORM\Column(type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['project:get', 'get', 'location:get'])]
    private $id;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['project:get', 'location:get', 'project:post', 'get'])]
    #[Assert\NotNull]
    private $address;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['project:get', 'location:get', 'project:post', 'get'])]
    #[Assert\NotNull]
    private $city;

    #[ORM\ManyToOne(targetEntity: FrenchDepartment::class, inversedBy: "locations")]
    #[Groups(['project:get', 'location:get', 'project:post', 'get'])]
    #[ORM\JoinColumn(name: "french_department_id", referencedColumnName: "id", nullable: false)]
    private $frenchDepartment;

    #[ORM\ManyToMany(targetEntity: Rate::class, inversedBy: "locations")]
    private $rates;

    #[ORM\OneToMany(targetEntity: Project::class, mappedBy: "location", cascade: ["persist"])]
    private $projects;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['project:get', 'location:get', 'project:post', 'get'])]
    #[Assert\NotNull]
    private $zipcode;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['project:get', 'location:get', 'project:post', 'get'])]
    #[Assert\NotNull]
    private $country;

    public function __construct()
    {
        $this->rates = new ArrayCollection();
        $this->projects = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getFrenchDepartment(): ?FrenchDepartment
    {
        return $this->frenchDepartment;
    }

    public function setFrenchDepartment(?FrenchDepartment $frenchDepartment): self
    {
        $this->frenchDepartment = $frenchDepartment;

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
        }

        return $this;
    }

    public function removeRate(Rate $rate): self
    {
        $this->rates->removeElement($rate);

        return $this;
    }

    /**
     * @return Collection|Project[]
     */
    public function getProjects(): Collection
    {
        return $this->projects;
    }

    public function addProject(Project $project): self
    {
        if (!$this->projects->contains($project)) {
            $this->projects[] = $project;
            $project->setLocation($this);
        }

        return $this;
    }

    public function removeProject(Project $project): self
    {
        if ($this->projects->removeElement($project)) {
            // set the owning side to null (unless already changed)
            if ($project->getLocation() === $this) {
                $project->setLocation(null);
            }
        }

        return $this;
    }

    public function getZipcode(): ?string
    {
        return $this->zipcode;
    }

    public function setZipcode(?string $zipcode): self
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;

        return $this;
    }
}

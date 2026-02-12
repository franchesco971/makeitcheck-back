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
use App\Repository\FrenchDepartmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: FrenchDepartmentRepository::class)]
#[ApiFilter(SearchFilter::class, properties: ['region' => 'exact'])]
#[ApiResource(
    operations: [
        new Get(normalizationContext: ['groups' => ['department:get']]), new Post(), new Delete(), new Put(), 
        new GetCollection(normalizationContext: ['groups' => ['department:get']])
    ]
)]
class FrenchDepartment
{
    #[ORM\Column(type: 'string')]
    #[ORM\Id]
    #[Groups(['project:get', 'department:get'])]
    private $id;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['project:get', 'department:get', 'get'])]
    private $label;

    #[ORM\ManyToOne(targetEntity: FrenchRegion::class, inversedBy: 'frenchDepartments')]
    #[Groups(['project:get', 'get'])]
    private $region;

    // /**
    //  * @ORM\OneToMany(targetEntity=Project::class, mappedBy="frenchDepartment")
    //  */
    // private $projects;

    #[Orm\OneToMany(targetEntity: Location::class, mappedBy: "frenchDepartment")]
    private $locations;

    public function __construct()
    {
        // $this->projects = new ArrayCollection();
        $this->locations = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(string $id): ?self
    {
        $this->id = $id;
        return $this;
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

    public function getRegion(): ?FrenchRegion
    {
        return $this->region;
    }

    public function setRegion(?FrenchRegion $region): self
    {
        $this->region = $region;

        return $this;
    }

    // /**
    //  * @return Collection|Project[]
    //  */
    // public function getProjects(): Collection
    // {
    //     return $this->projects;
    // }

    // public function addProject(Project $project): self
    // {
    //     if (!$this->projects->contains($project)) {
    //         $this->projects[] = $project;
    //         $project->setFrenchDepartment($this);
    //     }

    //     return $this;
    // }

    // public function removeProject(Project $project): self
    // {
    //     if ($this->projects->removeElement($project)) {
    //         // set the owning side to null (unless already changed)
    //         if ($project->getFrenchDepartment() === $this) {
    //             $project->setFrenchDepartment(null);
    //         }
    //     }

    //     return $this;
    // }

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
            $location->setFrenchDepartment($this);
        }

        return $this;
    }

    public function removeLocation(Location $location): self
    {
        if ($this->locations->removeElement($location)) {
            // set the owning side to null (unless already changed)
            if ($location->getFrenchDepartment() === $this) {
                $location->setFrenchDepartment(null);
            }
        }

        return $this;
    }
}

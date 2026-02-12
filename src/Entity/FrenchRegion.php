<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\FrenchRegionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: FrenchRegionRepository::class)]
#[ApiResource]
class FrenchRegion
{

    #[ORM\Column(type: 'string')]
    #[ORM\Id]
    #[Groups(['project:get', 'get'])]
    private $id;

    #[ORM\OneToMany(targetEntity: FrenchDepartment::class, mappedBy: "region")]
    private $frenchDepartments;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['project:get', 'get'])]
    private $label;

    public function __construct()
    {
        $this->frenchDepartments = new ArrayCollection();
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

    /**
     * @return Collection|FrenchDepartment[]
     */
    public function getFrenchDepartments(): Collection
    {
        return $this->frenchDepartments;
    }

    public function addFrenchDepartment(FrenchDepartment $frenchDepartment): self
    {
        if (!$this->frenchDepartments->contains($frenchDepartment)) {
            $this->frenchDepartments[] = $frenchDepartment;
            $frenchDepartment->setRegion($this);
        }

        return $this;
    }

    public function removeFrenchDepartment(FrenchDepartment $frenchDepartment): self
    {
        if ($this->frenchDepartments->removeElement($frenchDepartment)) {
            // set the owning side to null (unless already changed)
            if ($frenchDepartment->getRegion() === $this) {
                $frenchDepartment->setRegion(null);
            }
        }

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
}

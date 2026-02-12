<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\LinkRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: LinkRepository::class)]
#[ApiResource]
class Link
{
    #[ORM\Column(type: 'integer')]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[Groups(['get'])]
    private $id;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['get'])]
    private $url;

    #[ORM\ManyToOne(targetEntity: SocialNetwork::class, inversedBy: "links")]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get'])]
    private $socialNetwork;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "links")]
    #[ORM\JoinColumn(nullable: false)]
    private $user;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getSocialNetwork(): ?SocialNetwork
    {
        return $this->socialNetwork;
    }

    public function setSocialNetwork(?SocialNetwork $socialNetwork): self
    {
        $this->socialNetwork = $socialNetwork;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }
}

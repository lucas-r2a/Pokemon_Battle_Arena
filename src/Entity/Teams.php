<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\TeamsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[UniqueEntity('name')]
#[ORM\Entity(repositoryClass: TeamsRepository::class)]
class Teams
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'teams')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, PokemonTeam>
     */
    #[ORM\OneToMany(targetEntity: PokemonTeam::class, mappedBy: 'equipe')]
    #[Assert\Count(max: 6, maxMessage: "Une équipe ne peut avoir que 6 Pokémon maximum")]
    private Collection $pokemonTeams;

    public function __construct()
    {
        $this->pokemonTeams = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris')); 
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }


    /**
     * @return Collection<int, PokemonTeam>
     */
    public function getPokemonTeams(): Collection
    {
        return $this->pokemonTeams;
    }

    public function addPokemonTeam(PokemonTeam $pokemonTeam): static
    {
        if (!$this->pokemonTeams->contains($pokemonTeam)) {
            $this->pokemonTeams->add($pokemonTeam);
            $pokemonTeam->setEquipe($this);
        }

        return $this;
    }

    public function removePokemonTeam(PokemonTeam $pokemonTeam): static
    {
        if ($this->pokemonTeams->removeElement($pokemonTeam)) {
            // set the owning side to null (unless already changed)
            if ($pokemonTeam->getEquipe() === $this) {
                $pokemonTeam->setEquipe(null);
            }
        }

        return $this;
    }
}

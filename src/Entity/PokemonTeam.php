<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\PokemonTeamRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PokemonTeamRepository::class)]
class PokemonTeam
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\LessThan(1025)]
    #[Assert\GreaterThan(1)]
    private ?int $pokemon_api_id = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $nickname = null;

    #[ORM\Column]
    #[Assert\LessThan(100)]
    #[Assert\GreaterThan(1)]
    private ?int $level = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;
    public function __construct(){
        $this->createdAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris')); 
    }

    #[ORM\ManyToOne(inversedBy: 'pokemonTeams')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Teams $equipe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPokemonApiId(): ?int
    {
        return $this->pokemon_api_id;
    }

    public function setPokemonApiId(int $pokemon_api_id): static
    {
        $this->pokemon_api_id = $pokemon_api_id;

        return $this;
    }

    public function getNickname(): ?string
    {
        return $this->nickname;
    }

    public function setNickname(?string $nickname): static
    {
        $this->nickname = $nickname;

        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;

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

    public function getEquipe(): ?Teams
    {
        return $this->equipe;
    }

    public function setEquipe(?Teams $equipe_id): static
    {
        $this->equipe = $equipe_id;

        return $this;
    }
}

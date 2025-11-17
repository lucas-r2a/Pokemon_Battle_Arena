<?php

namespace App\Entity;

use App\Repository\BattleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BattleRepository::class)]
class Battle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\Column]
    private array $battle_data = [];

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Teams $player1Equipe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Teams $player2Equipe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Teams $winnerEquipe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getBattleData(): array
    {
        return $this->battle_data;
    }

    public function setBattleData(array $battle_data): static
    {
        $this->battle_data = $battle_data;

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

    public function getFinishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function setFinishedAt(?\DateTimeImmutable $finishedAt): static
    {
        $this->finishedAt = $finishedAt;

        return $this;
    }

    public function getPlayer1Equipe(): ?Teams
    {
        return $this->player1Equipe;
    }

    public function setPlayer1Equipe(?Teams $player1Equipe): static
    {
        $this->player1Equipe = $player1Equipe;

        return $this;
    }

    public function getPlayer2Equipe(): ?Teams
    {
        return $this->player2Equipe;
    }

    public function setPlayer2Equipe(?Teams $player2Equipe): static
    {
        $this->player2Equipe = $player2Equipe;

        return $this;
    }

    public function getWinnerEquipe(): ?Teams
    {
        return $this->winnerEquipe;
    }

    public function setWinnerEquipe(?Teams $winnerEquipe): static
    {
        $this->winnerEquipe = $winnerEquipe;

        return $this;
    }
}

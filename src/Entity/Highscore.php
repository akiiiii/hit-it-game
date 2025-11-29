<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'highscores')]
class Highscore
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50)]
    private string $playerName;

    #[ORM\Column(type: 'integer')]
    private int $reactionTimeMs;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct(string $playerName, int $reactionTimeMs)
    {
        $this->playerName = $playerName;
        $this->reactionTimeMs = $reactionTimeMs;
        $this->createdAt = new \DateTimeImmutable();
    }
}
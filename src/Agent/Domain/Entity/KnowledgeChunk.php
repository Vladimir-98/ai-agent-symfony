<?php

namespace App\Agent\Domain\Entity;

use App\Shared\Domain\Entity\EntityInterface;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[Orm\Index(columns: ['source'])]
class KnowledgeChunk implements EntityInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    public string $source = '';

    #[ORM\Column(length: 255)]
    public string $title = '';

    #[ORM\Column(length: 255)]
    public string $heading = '';

    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    #[ORM\Column(length: 64)]
    public string $contentHash = '';

    #[ORM\Column]
    public DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
}

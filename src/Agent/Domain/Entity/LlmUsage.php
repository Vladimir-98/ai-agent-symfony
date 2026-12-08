<?php

declare(strict_types=1);

namespace App\Agent\Domain\Entity;

use App\Shared\Domain\Entity\EntityInterface;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Type\User\UserIdType;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'llm_usage')]
#[ORM\Index(name: 'idx_llm_usage_user_id_created_at', columns: ['user_id', 'created_at'])]
class LlmUsage implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'user_id', type: UserIdType::class)]
    private UserId $user;

    #[ORM\Column(length: 100)]
    private string $model;

    #[ORM\Column]
    private int $inputTokens;

    #[ORM\Column]
    private int $outputTokens;

    #[ORM\Column(type: Types::FLOAT)]
    private float $costUsd;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        UserId $user,
        string $model,
        int $inputTokens,
        int $outputTokens,
        float $costUsd,
        ?DateTimeImmutable $createdAt = null,
    )
    {
        $this->user = $user;
        $this->model = $model;
        $this->inputTokens = $inputTokens;
        $this->outputTokens = $outputTokens;
        $this->costUsd = $costUsd;
        $this->createdAt = $createdAt ?? new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCostUsd(): float
    {
        return $this->costUsd;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}

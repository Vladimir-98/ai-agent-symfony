<?php

declare (strict_types=1);

namespace App\Agent\Domain\Entity;

use App\Agent\Domain\Enum\AgentRunStatus;
use App\Shared\Domain\Entity\EntityInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Type\AgentRun\AgentRunIdType;
use App\Shared\Infrastructure\Doctrine\Type\User\UserIdType;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'agent_run')]
#[ORM\Index(name: 'idx_agent_run_user_id_started_at', columns: ['user_id', 'started_at'])]
#[ORM\Index(name: 'idx_agent_run_status_started_at', columns: ['status', 'started_at'])]
class AgentRun implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: AgentRunIdType::class, unique: true)]
    private AgentRunId $uuid;

    #[ORM\Column(name: 'user_id', type: UserIdType::class)]
    private UserId $user;

    #[ORM\Column(length: 20, enumType: AgentRunStatus::class)]
    private AgentRunStatus $status;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $startedAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\Column]
    private int $inputTokens = 0;

    #[ORM\Column]
    private int $outputTokens = 0;

    #[ORM\Column(type: Types::FLOAT)]
    private float $costUsd = 0.0;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $failureReason = null;

    public function __construct(
        AgentRunId $uuid,
        UserId $user,
        DateTimeImmutable $startedAt,
    )
    {
        $this->uuid = $uuid;
        $this->user = $user;
        $this->startedAt = $startedAt;
        $this->status = AgentRunStatus::Running;
    }

    /**
     * Закрывает запуск терминальным статусом и фиксирует итоги.
     * Итоги приходят готовыми из памяти цикла, а не суммируются из шагов,
     * потому что шаги через очередь могут ещё не дойти до БД.
     */
    public function finish(
        AgentRunStatus $status,
        DateTimeImmutable $finishedAt,
        int $inputTokens,
        int $outputTokens,
        float $costUsd,
        ?string $failureReason = null,
    ): void
    {
        $this->status = $status;
        $this->finishedAt = $finishedAt;
        $this->inputTokens = $inputTokens;
        $this->outputTokens = $outputTokens;
        $this->costUsd = $costUsd;
        $this->failureReason = $failureReason;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): AgentRunId
    {
        return $this->uuid;
    }

    public function getUser(): UserId
    {
        return $this->user;
    }

    public function getStatus(): AgentRunStatus
    {
        return $this->status;
    }

    public function getStartedAt(): DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function getFinishedAt(): ?DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function getInputTokens(): int
    {
        return $this->inputTokens;
    }

    public function getOutputTokens(): int
    {
        return $this->outputTokens;
    }

    public function getCostUsd(): float
    {
        return $this->costUsd;
    }

    public function getFailureReason(): ?string
    {
        return $this->failureReason;
    }
}

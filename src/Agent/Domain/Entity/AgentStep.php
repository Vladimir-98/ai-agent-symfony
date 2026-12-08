<?php

declare(strict_types=1);

namespace App\Agent\Domain\Entity;

use App\Agent\Domain\Enum\AgentStepType;
use App\Shared\Domain\Entity\EntityInterface;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'agent_step')]
#[ORM\UniqueConstraint(name: 'idx_agent_step_run_id_position', columns: ['run_id', 'position'])]
class AgentStep implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: AgentRun::class)]
    #[ORM\JoinColumn(name: 'run_id', nullable: false, onDelete: 'CASCADE')]
    private AgentRun $run;

    #[ORM\Column]
    private int $position;

    #[ORM\Column(length: 10, enumType: AgentStepType::class)]
    private AgentStepType $type;

    #[ORM\Column(length: 100)]
    private string $name;

    /**
     * Для Tool: аргументы вызова. Для Llm: сводка запроса, а не весь контекст.
     * Персональные данные маскируются до записи.
     *
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $input;

    /** Результат тула или текст ответа модели. Обрезается по лимиту, см. $isTruncated. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $output;

    /** True, если input или output были урезаны по лимиту размера. */
    #[ORM\Column]
    private bool $isTruncated;

    #[ORM\Column(nullable: true)]
    private ?int $inputTokens;

    #[ORM\Column(nullable: true)]
    private ?int $outputTokens;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $costUsd;

    #[ORM\Column]
    private int $durationMs;

    #[Orm\Column]
    private bool $isError;


    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $errorMessage;

    /**
     * Попытки переключения моделей у Llm-шага: кто упал, почему, кто ответил.
     * Null, если ответила первая же модель.
     *
     * @var array<int, array<string, mixed>>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $attempts;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private DateTimeImmutable $createdAt;

    /**
     * @param array<string, mixed>|null $input
     * @param array<int, array<string, mixed>>|null $attempts
     */
    public function __construct(
        AgentRun $run,
        int $position,
        AgentStepType $type,
        string $name,
        int $durationMs,
        ?array $input = null,
        ?string $output = null,
        bool $isTruncated = false,
        ?int $inputTokens = null,
        ?int $outputTokens = null,
        ?float $costUsd = null,
        bool $isError = false,
        ?string $errorMessage = null,
        ?array $attempts = null,
    )
    {
        $this->run = $run;
        $this->position = $position;
        $this->type = $type;
        $this->name = $name;
        $this->durationMs = $durationMs;
        $this->input = $input;
        $this->output = $output;
        $this->isTruncated = $isTruncated;
        $this->inputTokens = $inputTokens;
        $this->outputTokens = $outputTokens;
        $this->costUsd = $costUsd;
        $this->isError = $isError;
        $this->errorMessage = $errorMessage;
        $this->attempts = $attempts;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRun(): AgentRun
    {
        return $this->run;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function getType(): AgentStepType
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getInput(): ?array
    {
        return $this->input;
    }

    public function getOutput(): ?string
    {
        return $this->output;
    }

    public function isTruncated(): bool
    {
        return $this->isTruncated;
    }

    public function getInputTokens(): ?int
    {
        return $this->inputTokens;
    }

    public function getOutputTokens(): ?int
    {
        return $this->outputTokens;
    }

    public function getCostUsd(): ?float
    {
        return $this->costUsd;
    }

    public function getDurationMs(): int
    {
        return $this->durationMs;
    }

    public function isError(): bool
    {
        return $this->isError;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function getAttempts(): ?array
    {
        return $this->attempts;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}

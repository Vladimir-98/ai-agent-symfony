<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Entity;

use App\PendingAction\Domain\Enum\PendingActionStatus;
use App\PendingAction\Domain\Enum\PendingActionType;
use App\Shared\Domain\Entity\EntityInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Type\Session\SessionIdType;
use App\Shared\Infrastructure\Doctrine\Type\User\UserIdType;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'pending_action')]
class PendingAction implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 16, enumType: PendingActionStatus::class)]
    private PendingActionStatus $status = PendingActionStatus::Pending;

    #[ORM\Column(length: 32, enumType: PendingActionType::class)]
    private PendingActionType $type;

    #[ORM\Column(name: 'user_id', type: UserIdType::class, nullable: true)]
    private UserId $user;

    #[ORM\Column(name: 'chat_session_id', type: SessionIdType::class)]
    private SessionId $session;

    #[ORM\Column(type: Types::JSON)]
    private array $payload;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private DateTimeImmutable $createdAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $resolvedAt = null;

    public function __construct(
        UserId $user,
        SessionId $session,
        PendingActionType $type,
        array $payload,
    )
    {
        $this->user = $user;
        $this->session = $session;
        $this->type = $type;
        $this->payload = $payload;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): UserId
    {
        return $this->user;
    }

    public function getSession(): SessionId
    {
        return $this->session;
    }

    public function getType(): PendingActionType
    {
        return $this->type;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function getStatus(): PendingActionStatus
    {
        return $this->status;
    }

    public function setStatus(PendingActionStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getResolvedAt(): ?DateTimeImmutable
    {
        return $this->resolvedAt;
    }

    public function setResolvedAt(?DateTimeImmutable $resolvedAt): self
    {
        $this->resolvedAt = $resolvedAt;

        return $this;
    }
}

<?php

namespace App\Agent\Domain\Entity;

use App\Shared\Domain\Entity\EntityInterface;
use App\Shared\Domain\ValueObject\Client\ClientId;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Type\Client\ClientIdType;
use App\Shared\Infrastructure\Doctrine\Type\Session\SessionIdType;
use App\Shared\Infrastructure\Doctrine\Type\User\UserIdType;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`chat_session`')]
class ChatSession implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: SessionIdType::class, unique: true)]
    private SessionId $uuid;

    #[ORM\Column(name: 'user_id', type: UserIdType::class)]
    private UserId $user;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $summary = null;

    #[ORM\Column]
    private ?DateTimeImmutable $createdAt;

    #[ORM\Column]
    private ?DateTimeImmutable $updatedAt;

    #[ORM\OneToMany(
        targetEntity: ChatMessage::class,
        mappedBy: 'session',
        orphanRemoval: true
    )]
    private Collection $messages;

    #[ORM\Column(options: ['default' => 0])]
    private int $summarizedUpToMessageId = 0;

    /** Клиент, с которым ведётся диалог; null, если диалог не привязан к клиенту. */
    #[ORM\Column(name: 'client_id', type: ClientIdType::class, nullable: true)]
    private ?ClientId $client;

    public function __construct(
        UserId $user,
        ?SessionId $uuid = null,
        ?ClientId $client = null
    )
    {
        $this->user = $user;
        $this->client = $client;
        $this->uuid = $uuid ?? SessionId::next();
        $this->messages = new ArrayCollection();
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = $this->createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): UserId
    {
        return $this->user;
    }

    public function setUser(UserId $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): self
    {
        $this->summary = $summary;

        return $this;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(ChatMessage $message): self
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setSession($this);
        }

        return $this;
    }

    public function removeMessage(ChatMessage $message): self
    {
        if($this->messages->contains($message)) {
            $this->messages->removeElement($message);
        }

        return $this;
    }

    public function getUuid(): SessionId
    {
        return $this->uuid;
    }

    public function setUuid(SessionId $uuid): self
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getSummarizedUpToMessageId(): int
    {
        return $this->summarizedUpToMessageId;
    }

    /**
     * Сохраняет новое резюме и сдвигает "закладку" на последнее сжатое сообщение.
     */
    public function applySummary(string $summary, int $upToMessageId): void
    {
        $this->summary = $summary;
        $this->summarizedUpToMessageId = $upToMessageId;
        $this->touch();
    }

    public function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }

    public function getClient(): ?ClientId
    {
        return $this->client;
    }
}

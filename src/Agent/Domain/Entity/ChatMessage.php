<?php

namespace App\Agent\Domain\Entity;

use App\Agent\Domain\Enum\Role;
use App\Shared\Domain\Entity\EntityInterface;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`chat_message`')]
#[ORM\Index(name: 'idx_chat_message_session_id', columns: ['session_id', 'id'])]
class ChatMessage implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, enumType: Role::class)]
    private Role $role;

    #[ORM\Column(type: Types::TEXT)]
    private string $content;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(targetEntity: ChatSession::class, inversedBy: 'messages')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ChatSession $session;

    public function __construct(
        ChatSession $session,
        Role $role,
        string $content
    )
    {
        $this->session = $session;
        $this->role = $role;
        $this->content = $content;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(Role $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getSession(): ChatSession
    {
        return $this->session;
    }

    public function setSession(ChatSession $session): self
    {
        $this->session = $session;

        return $this;
    }
}

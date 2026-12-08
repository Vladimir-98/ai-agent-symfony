<?php

declare(strict_types=1);

namespace App\User\Domain\Entity;

use App\Shared\Domain\Entity\EntityInterface;
use App\User\Domain\Enum\RoleEnum;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`role`')]
class Role implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64, unique: true, enumType: RoleEnum::class)]
    private RoleEnum $code;

    #[ORM\Column(type: Types::STRING, length: 255)]
    private string $name;

    /** @var list<string> Имена тулов, которые агент может вызывать для этого пользователя. */
    #[ORM\Column(type: Types::JSON, options: ['default' => '{}'])]
    private array $tools;

    /** Дневной лимит расхода агента в USD. null означает без лимита. */
    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $dailyBudgetUsd = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): RoleEnum
    {
        return $this->code;
    }

    public function setCode(RoleEnum $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /** @return string[] */
    public function getTools(): array
    {
        return $this->tools;
    }

    /** @param string[] $tools */
    public function setTools(array $tools): self
    {
        $this->tools = array_values(array_unique($tools));

        return $this;
    }

    public function allowsTool(string $toolName): bool
    {
        return in_array($toolName, $this->tools, true);
    }

    public function getDailyBudgetUsd(): ?float
    {
        return $this->dailyBudgetUsd;
    }

    public function setDailyBudgetUsd(?float $dailyBudgetUsd): self
    {
        $this->dailyBudgetUsd = $dailyBudgetUsd;

        return $this;
    }
}

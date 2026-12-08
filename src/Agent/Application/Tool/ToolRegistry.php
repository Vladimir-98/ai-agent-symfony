<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool;

use App\Agent\Application\Tool\Contract\ToolInterface;
use App\Agent\Application\Tool\Dto\ToolDefinition;
use LogicException;

/**
 * Реестр всех доступных инструментов агента.
 * Новый тул подключается созданием класса с ToolInterface, реестр менять не нужно.
 */
final class ToolRegistry
{
    /**
     * @var array<string, ToolInterface>
     */
    private array $tools = [];

    /**
     * @param iterable<ToolInterface> $tools
     * @throws LogicException
     */
    public function __construct(iterable $tools)
    {
        foreach ($tools as $tool) {
            $name = $tool->getName();

            if (isset($this->tools[$name])) {
                throw new LogicException("Tool '$name' already exists.");
            }

            $this->tools[$name] = $tool;
        }
    }

    public function find(string $name): ?ToolInterface
    {
        return $this->tools[$name] ?? null;
    }

    /**
     * Описания только тех тулов, что доступны роли.
     *
     * @param list<string> $allowedTools
     * @return list<ToolDefinition>
     */
    public function definitions(array $allowedTools): array
    {
        $unknown = array_diff($allowedTools, array_keys($this->tools));

        if ($unknown !== []) {
            throw new LogicException(sprintf('Unknown tools in role config: %s.', implode(', ', $unknown)));
        }

        return array_values(array_map(
            static fn(ToolInterface $tool): ToolDefinition => new ToolDefinition(
                $tool->getName(),
                $tool->getDescription(),
                $tool->getInputSchema(),
                $tool->getPrompt(),
            ),
            array_intersect_key($this->tools, array_flip($allowedTools)),
        ));
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\Dto;

/**
 * Описание инструмента, доступного LLM.
 */
final readonly class ToolDefinition
{
    public function __construct(
        public string $name,
        public string $description,
        public array $inputSchema,
        public string $prompt,
    )
    {
    }
}

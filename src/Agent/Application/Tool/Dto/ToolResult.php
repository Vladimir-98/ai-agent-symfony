<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\Dto;

/**
 * Результат выполнения инструмента.
 */
final readonly class ToolResult
{
    public function __construct(
        public string $toolCallId,
        public string $content,
        public bool $isError = false,
    )
    {
    }
}

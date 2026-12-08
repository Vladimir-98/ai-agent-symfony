<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\Dto;

/**
 * ToolCall содержит информацию о том,
 * какой инструмент и с какими аргументами вызвать.
 */
final readonly class ToolCall
{
    public function __construct(
        public string $id,
        public string $name,
        public array $arguments,
        public ?string $thoughtSignature = null,
    )
    {
    }
}

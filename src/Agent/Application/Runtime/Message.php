<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\Agent\Application\Tool\Dto\ToolResult;
use App\Agent\Domain\Enum\Role;

/**
 * Сообщение в истории диалога с LLM.
 * Может представлять сообщение пользователя, ассистента
 * или результаты выполнения инструментов.
 */
final readonly class Message
{
    /**
     * @param ToolCall[] $toolCalls
     * @param ToolResult[] $toolResults
     */
    public function __construct(
        public Role $role,
        public string $text = '',
        public array $toolCalls = [],
        public array $toolResults = []
    )
    {
    }

    /**
     * Создаёт сообщение от пользователя.
     */
    public static function user(string $text): self
    {
        return new self(
            role: Role::User,
            text: $text
        );
    }

    /**
     * Создаёт сообщение от ассистента.
     *
     * @param ToolCall[] $toolCalls
     */
    public static function assistant(string $text, array $toolCalls = []): self
    {
        return new self(
            role: Role::Assistant,
            text: $text,
            toolCalls: $toolCalls
        );
    }

    /**
     * Создаёт сообщение с результатами выполнения инструментов.
     *
     * @param ToolResult[] $results Результаты выполнения инструментов.
     */
    public static function toolResults(array $results): self
    {
        return new self(
            role: Role::Assistant,
            toolResults: $results,
        );
    }
}

<?php

namespace App\LlmGateway\Llm\In;

use App\Agent\Application\Runtime\Message;
use App\Agent\Application\Tool\Dto\ToolDefinition;

/**
 * Запрос к Модели.
 */
final readonly class LlmRequest
{
    /**
     * @param list<Message> $messages
     * @param list<ToolDefinition> $tools
     */
    public function __construct(
        public array $messages,
        public ?string $system = null,
        public array $tools = [],
        public int $maxTokens = 1024,
        public float $temperature = 0.0,
    )
    {
    }
}

<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\OpenAi;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\LlmGateway\Llm\Out\LlmResponse;
use App\LlmGateway\Llm\Out\Usage;

final readonly class OpenAiResponseMapper
{
    /**
     * @param array<string, mixed> $data
     */
    public function toResponse(array $data, string $model): LlmResponse
    {
        $usageData = $data['usage'] ?? [];
        $choice = $data['choices'][0] ?? [];
        $message = $choice['message'] ?? [];

        $toolCalls = [];

        foreach ($message['tool_calls'] ?? [] as $toolCall) {
            $function = $toolCall['function'] ?? [];

            $toolCalls[] = new ToolCall(
                id: (string)$toolCall['id'],
                name: (string)$function['name'],
                arguments: $this->decodeArguments($function['arguments'] ?? '{}'),
            );
        }

        return new LlmResponse(
            text: $message['content'] ?? '',
            toolCalls: $toolCalls,
            usage: new Usage(
                inputTokens: $usageData['prompt_tokens'] ?? 0,
                outputTokens: $usageData['completion_tokens'] ?? 0,
            ),
            stopReason: $choice['finish_reason'] ?? 'stop',
            modelName: $data['model'] ?? $model,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeArguments(string $json): array
    {
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) return [];

        return $decoded;
    }
}

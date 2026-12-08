<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\OpenAi;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\Agent\Application\Tool\Dto\ToolDefinition;
use App\LlmGateway\Llm\In\LlmRequest;
use JsonException;
use stdClass;

final readonly class OpenAiRequestMapper
{
    public function toPayload(LlmRequest $request, string $model): array
    {
        $payload = [
            'model' => $model,
            'messages' => $this->convertMessages($request),
            'max_tokens' => $request->maxTokens,
            'temperature' => $request->temperature,
            'reasoning_effort' => 'low',
        ];

        if ($request->tools !== []) {
            $payload['tools'] = $this->convertTools($request->tools);
        }

        return $payload;
    }

    /**
     * @return list<int, array<string, mixed>>
     * @throws JsonException
     */
    private function convertMessages(LlmRequest $request): array
    {
        $messages = [];

        if ($request->system !== null) {
            $messages[] = [
                'role' => 'system',
                'content' => $request->system
            ];
        }

        foreach ($request->messages as $message) {

            if ($message->toolResults !== []) {
                foreach ($message->toolResults as $result) {
                    $messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $result->toolCallId,
                        'content' => $result->content,
                    ];
                }

                continue;
            }

            $item = [
                'role' => $message->role->value,
                'content' => $message->text !== '' ? $message->text : null,
            ];

            if ($message->toolCalls !== []) {
                $item['tool_calls'] = array_map(
                    static fn(ToolCall $call): array => [
                        'id' => $call->id,
                        'type' => 'function',
                        'function' => [
                            'name' => $call->name,
                             'arguments' => json_encode((object)$call->arguments, \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR),
                        ],
                    ],
                    $message->toolCalls,
                );
            }

            $messages[] = $item;
        }

        return $messages;
    }

    /**
     * @param list<ToolDefinition> $tools
     * @return list<array<string, mixed>>
     */
    private function convertTools(array $tools): array
    {
        $declarations = [];
        foreach ($tools as $tool) {

            $declaration = [
                'type' => 'function',
                'function' => [
                    'name' => $tool->name,
                    'description' => $tool->description,
                    'parameters' => new StdClass(),
                    'additionalProperties' => false,
                ],
            ];

            if (!empty($tool->inputSchema['properties'])) {
                $declaration['function']['parameters'] = $tool->inputSchema;
            }

            $declarations[] = $declaration;
        }

        return $declarations;
    }
}

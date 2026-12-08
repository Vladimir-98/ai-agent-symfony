<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Gemini;

use App\Agent\Application\Runtime\Message;
use App\Agent\Application\Tool\Dto\ToolDefinition;
use App\Agent\Domain\Enum\Role;
use App\LlmGateway\Llm\In\LlmRequest;
use stdClass;

final readonly class GeminiRequestMapper
{
    /**
     * @return array<string, mixed>
     */
    public function toPayload(LlmRequest $request): array
    {
        $payload = [
            'contents' => $this->convertMessages($request->messages),
            'generationConfig' => [
                'temperature' => $request->temperature,
                'maxOutputTokens' => $request->maxTokens,
                'thinkingConfig' => ['thinkingLevel' => 'low'],
            ],
        ];

        if ($request->system !== null) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $request->system]],
            ];
        }

        if ($request->tools !== []) {
            $payload['tools'] = $this->convertTools($request->tools);
        }

        return $payload;
    }

    /**
     * @param list<Message> $messages
     *
     * @return list<array<string, mixed>>
     */
    private function convertMessages(array $messages): array
    {
        $toolNames = $this->collectToolNames($messages);

        return array_map(
            fn(Message $message): array => [
                'role' => $message->role === Role::Assistant ? 'model' : 'user',
                'parts' => $this->convertParts($message, $toolNames),
            ],
            array_values($messages),
        );
    }

    /**
     * @param list<Message> $messages
     *
     * @return array<string, string>
     */
    private function collectToolNames(array $messages): array
    {
        $toolNames = [];

        foreach ($messages as $message) {
            foreach ($message->toolCalls as $call) {
                $toolNames[$call->id] = $call->name;
            }
        }

        return $toolNames;
    }

    /**
     * @param array<string, string> $toolNames
     * @return list<array<string, mixed>>
     */
    private function convertParts(Message $message, array $toolNames): array
    {
        $parts = [];

        if ($message->text !== '') {
            $parts[] = ['text' => $message->text];
        }

        foreach ($message->toolCalls as $call) {
            $part = [
                'functionCall' => [
                    'name' => $call->name,
                    'args' => (object)$call->arguments,
                ],
            ];

            if ($call->thoughtSignature !== null) {
                $part['thoughtSignature'] = $call->thoughtSignature;
            }

            $parts[] = $part;
        }

        foreach ($message->toolResults as $result) {
            $parts[] = [
                'functionResponse' => [
                    'name' => $toolNames[$result->toolCallId] ?? $result->toolCallId,
                    'response' => (object)$this->toResponseObject($result->content, $result->isError),
                ],
            ];
        }

        return $parts !== [] ? $parts : [['text' => '']];
    }

    /**
     * @return array<string, mixed>
     */
    private function toResponseObject(string $content, bool $isError): array
    {
        if ($isError) {
            return ['error' => $content];
        }

        $decoded = json_decode($content, true);

        if (is_array($decoded) && !array_is_list($decoded)) {
            return $decoded;
        }

        return ['result' => $decoded ?? $content];
    }

    /**
     * @param ToolDefinition[] $tools
     * @return list<array<string, mixed>>
     */
    private function convertTools(array $tools): array
    {
        $declarations = [];

        foreach ($tools as $tool) {
            $declaration = [
                'name' => $tool->name,
                'description' => $tool->description,
                'parameters' => new StdClass(),
            ];

            if (!empty($tool->inputSchema['properties'])) {
                $declaration['parameters'] = $tool->inputSchema;
            }

            $declarations[] = $declaration;
        }

        return [['functionDeclarations' => $declarations]];
    }
}

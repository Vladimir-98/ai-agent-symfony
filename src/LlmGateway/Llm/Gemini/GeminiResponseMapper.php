<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Gemini;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\LlmGateway\Llm\Out\LlmResponse;
use App\LlmGateway\Llm\Out\Usage;
use Symfony\Component\Uid\Uuid;

final readonly class GeminiResponseMapper
{
    /**
     * @param array<string, mixed> $data Декодированный JSON-ответ Gemini.
     */
    public function toResponse(array $data, string $fallbackModel): LlmResponse
    {
        $candidate = $data['candidates'][0] ?? [];
        $text = '';
        $toolCalls = [];

        foreach ($candidate['content']['parts'] ?? [] as $part) {
            // служебные «мысли» модели в ответ не включаем
            if (($part['thought'] ?? false) === true) {
                continue;
            }

            if (isset($part['text'])) {
                $text .= $part['text'];
            }

            if (isset($part['functionCall'])) {
                $toolCalls[] = $this->toToolCall($part);
            }
        }

        return new LlmResponse(
            text: $text,
            toolCalls: $toolCalls,
            usage: $this->toUsage($data['usageMetadata'] ?? []),
            stopReason: $candidate['finishReason'] ?? 'UNKNOWN',
            modelName: $data['modelVersion'] ?? $fallbackModel,
        );
    }

    /**
     * @param array<string, mixed> $part
     */
    private function toToolCall(array $part): ToolCall
    {
        $functionCall = $part['functionCall'];
        $arguments = $functionCall['args'] ?? null;

        return new ToolCall(
            id: (string)($functionCall['id'] ?? 'call_' . Uuid::v7()->toRfc4122()),
            name: (string)$functionCall['name'],
            arguments: is_array($arguments) ? $arguments : [],
            thoughtSignature: $part['thoughtSignature'] ?? null,
        );
    }

    /**
     * @param array<string, mixed> $usageData
     */
    private function toUsage(array $usageData): Usage
    {
        return new Usage(
            inputTokens: $usageData['promptTokenCount'] ?? 0,
            outputTokens: ($usageData['candidatesTokenCount'] ?? 0) + ($usageData['thoughtsTokenCount'] ?? 0),
        );
    }
}

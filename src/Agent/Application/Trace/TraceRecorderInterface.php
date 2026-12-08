<?php

declare(strict_types=1);

namespace App\Agent\Application\Trace;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\Agent\Application\Tool\Dto\ToolResult;
use App\Agent\Domain\Enum\AgentRunStatus;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\Out\LlmResponse;

/**
 * Единственная точка, через которую Loop пишет трассу запуска.
 */
interface TraceRecorderInterface
{
    public function startRun(string $userUuid): AgentRunTrace;

    public function recordLlmStep(
        string $userUuid,
        AgentRunTrace $trace,
        LlmRequest $request,
        LlmResponse $response,
        int $durationMs,
    ): void;

    public function recordToolStep(
        AgentRunTrace $trace,
        ToolCall $call,
        ToolResult $result,
        int $durationMs,
    ): void;

    /**
     * @param string|null $reason имя сработавшего guard-а или текст ошибки;
     */
    public function finishRun(
        AgentRunTrace $trace,
        AgentRunStatus $status,
        ?string $reason = null,
    ): void;

    /**
     * Пишет отдельно для юзера LlmUsage
     */
    public function recordUserUsage(
        string $userUuid,
        LlmResponse $response,
        float $cost
    ): void;
}

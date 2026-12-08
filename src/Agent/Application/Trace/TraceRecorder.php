<?php

declare(strict_types=1);

namespace App\Agent\Application\Trace;

use App\Agent\Application\Tool\Dto\ToolCall;
use App\Agent\Application\Tool\Dto\ToolResult;
use App\Agent\Application\UseCase\AgentRun\Command\FinishAgentRun\FinishAgentRunCommand;
use App\Agent\Application\UseCase\AgentRun\Command\RecordAgentRun\RecordAgentStepCommand;
use App\Agent\Application\UseCase\AgentRun\Command\StartAgentRun\StartAgentRunCommand;
use App\Agent\Application\UseCase\LlmUsage\Command\CreateLlmUsage\CreateLlmUsageCommand;
use App\Agent\Domain\Enum\AgentRunStatus;
use App\Agent\Domain\Enum\AgentStepType;
use App\LlmGateway\Llm\CostCalculatorInterface;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\Out\LlmAttempt;
use App\LlmGateway\Llm\Out\LlmResponse;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Throwable;

final readonly class TraceRecorder implements TraceRecorderInterface
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private CostCalculatorInterface $costCalculator,
        private TraceSanitizer $sanitizer,
        #[Autowire(service: 'monolog.logger.trace')]
        private LoggerInterface $logger,
    )
    {
    }

    public function startRun(string $userUuid): AgentRunTrace
    {
        $trace = new AgentRunTrace(
            runUuid: AgentRunId::next()->value(),
            startedAt: new \DateTimeImmutable()->format(DATE_ATOM)
        );

        $ok = $this->safely($trace, 'start_run',
            fn() => $this->commandBus->dispatch(
                new StartAgentRunCommand(
                    uuid: $trace->getRunUuid(),
                    userUuid: $userUuid,
                    startedAt: $trace->getStartedAt()
                )
            ));

        if ($ok) $trace->markStarted();

        $this->logger->info('Agent run started', ['run_uuid' => $trace->getRunUuid(), 'user_uuid' => $userUuid]);

        return $trace;
    }

    public function finishRun(AgentRunTrace $trace, AgentRunStatus $status, ?string $reason = null): void
    {
        $this->logger->info('Agent run finished', [
            'run_uuid' => $trace->getRunUuid(),
            'status' => $status->value,
            'reason' => $reason,
            'input_tokens' => $trace->getInputTokens(),
            'output_tokens' => $trace->getOutputTokens(),
            'cost_usd' => $trace->getCostUsd(),
        ]);

        if (!$trace->isStarted()) return;

        $this->safely($trace, 'finish_run',
            fn() => $this->commandBus->dispatch(
                new FinishAgentRunCommand(
                    runUuid: $trace->getRunUuid(),
                    status: $status->value,
                    finishedAt: new \DateTimeImmutable()->format(DATE_ATOM),
                    inputTokens: $trace->getInputTokens(),
                    outputTokens: $trace->getOutputTokens(),
                    costUsd: $trace->getCostUsd(),
                    failureReason: $reason,
                )
            )
        );
    }

    /**
     * Пишет для трассы и для юзера отдельно
     */
    public function recordLlmStep(string $userUuid, AgentRunTrace $trace, LlmRequest $request, LlmResponse $response, int $durationMs): void
    {
        $position = $trace->incrementStepPosition();

        $costUsd = $this->costCalculator->calculateLlm($response);

        // пишет отдельно для юзера
        $this->recordUserUsage($userUuid, $response, $costUsd);

        $trace->addUsage($response->usage->inputTokens, $response->usage->outputTokens, $costUsd);

        $attempts = array_map(static fn(LlmAttempt $a) => $a->toArray(), $response->attempts);

        $this->logStep(
            $trace, $position, AgentStepType::Llm, $response->modelName, $durationMs,
            [
                'input_tokens' => $response->usage->inputTokens,
                'output_tokens' => $response->usage->outputTokens,
                'cost_usd' => $costUsd,
                'stop_reason' => $response->stopReason,
                'tool_calls' => array_map(static fn($c) => $c->name, $response->toolCalls),
                'attempts' => $attempts,
            ],
            count($attempts) > 1 ? LogLevel::WARNING : LogLevel::INFO,
        );

        if (!$trace->isStarted()) return;

        [$output, $truncated] = $this->sanitizer->text($response->text);
        $this->safely($trace, 'llm_step',
            fn() => $this->commandBus->dispatch(
                new RecordAgentStepCommand(
                    runUuid: $trace->getRunUuid(),
                    position: $position,
                    type: AgentStepType::Llm->value,
                    name: $response->modelName,
                    durationMs: $durationMs,
                    input: [
                        'messages_count' => count($request->messages),
                        'tools' => array_map(static fn($tool) => $tool->name, $request->tools),
                        'stop_reason' => $response->stopReason,
                        'tool_calls' => array_map(static fn($call) => $call->name, $response->toolCalls),
                    ],
                    output: $output,
                    isTruncated: $truncated,
                    inputTokens: $response->usage->inputTokens,
                    outputTokens: $response->usage->outputTokens,
                    costUsd: $costUsd,
                    isError: false,
                    errorMessage: null,
                    attempts: $response->attempts,
                )
            )
        );
    }

    public function recordToolStep(AgentRunTrace $trace, ToolCall $call, ToolResult $result, int $durationMs): void
    {
        $position = $trace->incrementStepPosition();

        [$input, $inputTruncated] = $this->sanitizer->array($call->arguments);
        [$output, $outputTruncated] = $this->sanitizer->text($result->content);

        $this->logStep(
            $trace, $position, AgentStepType::Tool, $call->name, $durationMs,
            [
                'arguments' => $input,
                'error' => $result->isError ? mb_substr($output, 0, 200) : null,
            ],
            $result->isError ? LogLevel::WARNING : LogLevel::INFO,
        );

        if (!$trace->isStarted()) return;

        $this->safely($trace, 'tool_step',
            fn() => $this->commandBus->dispatch(
                new RecordAgentStepCommand(
                    runUuid: $trace->getRunUuid(),
                    position: $position,
                    type: AgentStepType::Tool->value,
                    name: $call->name,
                    durationMs: $durationMs,
                    input: $input,
                    output: $output,
                    isTruncated: $inputTruncated || $outputTruncated,
                    inputTokens: null,
                    outputTokens: null,
                    costUsd: null,
                    isError: $result->isError,
                    errorMessage: $result->isError ? $output : null,
                    attempts: null,
                )
            )
        );
    }

    private function logStep(
        AgentRunTrace $trace,
        int $position,
        AgentStepType $type,
        string $name,
        int $durationMs,
        array $extra = [],
        string $level = LogLevel::INFO,
    ): void
    {
        $this->logger->log($level, 'Agent step', [
                'run_uuid' => $trace->getRunUuid(),
                'position' => $position,
                'type' => $type->value,
                'name' => $name,
                'duration_ms' => $durationMs,
            ] + $extra);
    }

    private function safely(AgentRunTrace $trace, string $operation, callable $action): bool
    {
        try {
            $action();
            return true;
        } catch (Throwable $e) {
            $this->logger->error('Trace write failed', [
                'run_uuid' => $trace->getRunUuid(),
                'operation' => $operation,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function recordUserUsage(string $userUuid, LlmResponse $response, float $cost): void
    {
        $this->commandBus->dispatch(new CreateLlmUsageCommand(
                userUuid: $userUuid,
                model: $response->modelName,
                inputTokens: $response->usage->inputTokens,
                outputTokens: $response->usage->outputTokens,
                costUsd: $cost,
            )
        );
    }
}

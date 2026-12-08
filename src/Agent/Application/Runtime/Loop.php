<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime;

use App\Agent\Application\Exception\Runtime\AgentRuntimeException;
use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Guard\GuardExecutor;
use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Runtime\Out\LoopResponse;
use App\Agent\Application\Tool\ToolExecutor;
use App\Agent\Application\Trace\TraceRecorderInterface;
use App\Agent\Domain\Enum\AgentRunStatus;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\LlmClientInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Агентный цикл: модель, запрос тула → результат → модель, пока она
 * не ответит обычным текстом или не исчерпается лимит итераций.
 */
final readonly class Loop
{
    public function __construct(
        private LlmClientInterface $llmClient,
        private ToolExecutor $toolExecutor,
        private GuardExecutor $guardExecutor,
        private TraceRecorderInterface $traceRecorder,
        private LoggerInterface $logger,
    )
    {
    }

    /**
     * @throws AgentRuntimeException
     */
    public function run(LoopRequest $request): LoopResponse
    {
        $user = $request->user;
        $loopContext = new LoopContext();
        $messages = $request->session->messages;
        $trace = $this->traceRecorder->startRun($user->uuid);

        try {

            while (true) {
                // Фиксируем для трассы
                $startedAt = hrtime(true);

                $this->guardExecutor->check($loopContext, $user);

                $loopContext->incrementIterations();

                $llmRequest = new LlmRequest(
                    messages: $messages,
                    system: $request->system,
                    tools: $request->tools
                );

                $response = $this->llmClient->chat($llmRequest);

                $this->traceRecorder->recordLlmStep($user->uuid, $trace, $llmRequest, $response, $this->elapsedMs($startedAt));

                $messages[] = Message::assistant(
                    text: $response->text,
                    toolCalls: $response->toolCalls
                );

                if ($response->toolCalls === []) {

                    $this->traceRecorder->finishRun($trace, AgentRunStatus::Completed);

                    return new LoopResponse(
                        text: $response->text,
                        messages: $messages,
                        runUuid: $trace->getRunUuid()
                    );
                }

                $toolResults = [];
                foreach ($response->toolCalls as $call) {

                    $toolStartedAt = hrtime(true);
                    $toolResult = $this->toolExecutor->execute($call, $request);

                    $this->traceRecorder->recordToolStep($trace, $call, $toolResult, $this->elapsedMs($toolStartedAt));

                    $toolResults[] = $toolResult;
                }

                $messages[] = Message::toolResults($toolResults);
            }
        } catch (GuardException $e) {

            $this->traceRecorder->finishRun($trace, AgentRunStatus::GuardStopped, $e->getMessage());

            $this->logger->error($e->getMessage());

            return new LoopResponse(
                text: $e->getMessage(),
                messages: $messages,
                completed: false,
                runUuid: $trace->getRunUuid()
            );

        } catch (Throwable $e) {

            $this->logger->error($e->getPrevious()->getMessage());

            $this->traceRecorder->finishRun($trace, AgentRunStatus::Failed, $e->getMessage());
            throw new AgentRuntimeException();
        }
    }

    private function elapsedMs(int $startedAt): int
    {
        return (int)((hrtime(true) - $startedAt) / 1_000_000);
    }
}

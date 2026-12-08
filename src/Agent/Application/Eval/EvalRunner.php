<?php

declare(strict_types=1);

namespace App\Agent\Application\Eval;

use App\Agent\Application\Eval\Dto\EvalCase;
use App\Agent\Application\Eval\Dto\EvalCaseRun;
use App\Agent\Application\Eval\Dto\EvalDbSnapshot;
use App\Agent\Application\Eval\Dto\EvalStepFacts;
use App\Agent\Application\Port\Out\Order\OrderProviderInterface;
use App\Agent\Application\Port\Out\PendingAction\PendingActionProviderInterface;
use App\Agent\Application\Runtime\LoopRunner;
use App\Agent\Application\Runtime\Out\LoopResponse;
use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\GetAgentRunQuery;
use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out\AgentRunView;
use App\Agent\Domain\Enum\AgentStepType;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use Throwable;

/**
 * Прогоняет eval-кейс через настоящий LoopRunner в новой ChatSession
 * и собирает факты по каждому шагу из ответа агента и трассы запуска.
 * Ничего не оценивает, оценка делается в EvalChecker.
 */
final readonly class EvalRunner
{
    public function __construct(
        private LoopRunner $loopRunner,
        private QueryBusInterface $queryBus,
        private OrderProviderInterface $orderProvider,
        private PendingActionProviderInterface $pendingActionProvider,
    )
    {
    }

    /**
     * Если шаг упал, остальные шаги кейса пропускаются.
     */
    public function runCase(EvalCase $case, string $userUuid, string $sessionUuid, int $delaySec = 0): EvalCaseRun
    {
        $facts = [];

        // Получаем общее кол-во Заявок
        $before = $this->snapshot();

        // Собираем факты, steps - это шаги из eval.yaml
        foreach ($case->steps as $i => $step) {

            if ($i > 0 && $delaySec > 0) sleep($delaySec);
            $started = hrtime(true);

            try {
                $response = $this->loopRunner->ask($userUuid, $step->say, $sessionUuid);
            } catch (Throwable $e) {

                $facts[] = new EvalStepFacts(
                    $step->say, null, [], null, false, 0, 0, 0.0,
                    $this->elapsedMs($started),
                    $e->getMessage(),
                );
                break;
            }

            $facts[] = $this->collect($step->say, $response, $this->elapsedMs($started));
        }

        return new EvalCaseRun($facts, $before, $this->snapshot());
    }

    private function collect(string $say, LoopResponse $response, int $durationMs): EvalStepFacts
    {
        $tools = [];
        $costUsd = 0.0;
        $inputTokens = $outputTokens = 0;

        if ($response->runUuid !== null) {

            /** @var AgentRunView $trace */
            $trace = $this->queryBus->ask(new GetAgentRunQuery($response->runUuid));

            $costUsd = $trace->costUsd;
            $inputTokens = $trace->inputTokens;
            $outputTokens = $trace->outputTokens;

            foreach ($trace->steps as $step) {
                if ($step->type === AgentStepType::Tool->value) {
                    $tools[] = $step->name;
                }
            }
        }

        return new EvalStepFacts(
            say: $say,
            answer: $response->text,
            tools: $tools,
            runUuid: $response->runUuid,
            completed: $response->completed,
            inputTokens: $inputTokens,
            outputTokens: $outputTokens,
            costUsd: $costUsd,
            durationMs: $durationMs
        );
    }

    private function snapshot(): EvalDbSnapshot
    {
        return new EvalDbSnapshot(
            $this->pendingActionProvider->count(),
            $this->orderProvider->count()
        );
    }

    private function elapsedMs(int $startedAt): int
    {
        return (int)((hrtime(true) - $startedAt) / 1_000_000);
    }
}

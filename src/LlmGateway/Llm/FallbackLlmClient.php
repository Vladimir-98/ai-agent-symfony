<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm;

use App\LlmGateway\Exception\AllProvidersUnavailableException;
use App\LlmGateway\Exception\FailoverableException;
use App\LlmGateway\Exception\ProviderUnavailableException;
use App\LlmGateway\Exception\RateLimitException;
use App\LlmGateway\Llm\Enum\LlmAttemptOutcome;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\Out\LlmAttempt;
use App\LlmGateway\Llm\Out\LlmResponse;
use Psr\Cache\InvalidArgumentException;

/**
 * Последовательно пробует LLM-клиенты
 */
final readonly class FallbackLlmClient implements LlmClientInterface
{
    /**
     * @param iterable<LlmClientInterface> $clients
     * @param ModelHealth $modelHealth
     */
    public function __construct(
        private iterable $clients,
        private ModelHealth $modelHealth
    )
    {
    }

    public function getName(): string
    {
        return 'fallback';
    }

    /**
     * @throws InvalidArgumentException
     */
    public function chat(LlmRequest $request): LlmResponse
    {
        $attempts = [];
        $lastException = null;

        foreach ($this->clients as $client) {

            $modelName = $client->getName();

            if ($this->modelHealth->isCoolingDown($modelName)) {
                $attempts[] = $this->createLlmAttempt($modelName, LlmAttemptOutcome::SkippedCoolingDown);
                continue;
            }

            $startedAt = hrtime(true);

            try {
                $response = $client->chat($request);

                $this->modelHealth->reset($modelName);

                $attempts[] = $this->createLlmAttempt($modelName, LlmAttemptOutcome::Success, $startedAt);

                return $response->withAttempts($attempts);

            } catch (FailoverableException $e) {

                $outcome = LlmAttemptOutcome::AccessDenied;

                if ($e instanceof RateLimitException) {
                    $outcome = LlmAttemptOutcome::RateLimited;
                    $this->modelHealth->coolDown($modelName, $e->retryAfter);
                }

                if ($e instanceof ProviderUnavailableException) {
                    $outcome = LlmAttemptOutcome::Unavailable;
                    $this->modelHealth->coolDown($modelName);
                }

                $attempts[] = $this->createLlmAttempt($modelName, $outcome, $startedAt, $e->getMessage());

                $lastException = $e;
            }
        }

        throw new AllProvidersUnavailableException($attempts, $lastException);
    }

    private function createLlmAttempt(
        string $clientName,
        LlmAttemptOutcome $outcome,
        ?int $startedAt = null,
        ?string $error = null
    ): LlmAttempt
    {
        $durationMs = $startedAt === null ? 0 : intdiv(hrtime(true) - $startedAt, 1_000_000);

        return new LlmAttempt(
            clientName: $clientName,
            outcome: $outcome,
            error: $error,
            durationMs: $durationMs,
        );
    }
}

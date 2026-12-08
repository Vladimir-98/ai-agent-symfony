<?php

declare(strict_types=1);

namespace App\LlmGateway\Exception;

use App\LlmGateway\Llm\Out\LlmAttempt;
use Throwable;

/**
 * Нет доступных Моделей
 */
final class AllProvidersUnavailableException extends LlmException
{
    /**
     * @param list<LlmAttempt> $attempts
     */
    public function __construct(
        private readonly array $attempts = [],
        ?Throwable $previous = null
    )
    {
        parent::__construct(
            'All models are unavailable: ' . $this->summarize($attempts),
            0,
            $previous
        );
    }

    /**
     * @return list<LlmAttempt>
     */
    public function getAttempts(): array
    {
        return $this->attempts;
    }

    /**
     * @param list<LlmAttempt> $attempts
     */
    private function summarize(array $attempts): string
    {
        if ($attempts === []) {
            return 'Is not a single model in the chain.';
        }

        return implode(', ', array_map(
            static fn(LlmAttempt $a) => $a->clientName . ' (' . $a->outcome->value . ')',
            $attempts,
        ));
    }
}

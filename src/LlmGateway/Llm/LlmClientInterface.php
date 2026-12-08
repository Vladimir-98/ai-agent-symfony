<?php

namespace App\LlmGateway\Llm;

use App\LlmGateway\Exception\LlmException;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\Out\LlmResponse;
use Psr\Cache\InvalidArgumentException;

/**
 * Контракт клиента для работы с LLM.
 */
interface LlmClientInterface
{
    /**
     * @throws LlmException
     */
    public function chat(LlmRequest $request): LlmResponse;

    public function getName(): string;
}

<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm\Enum;

/**
 * Чем закончилась одна попытка обратиться к модели внутри FallbackLlmClient.
 */
enum LlmAttemptOutcome: string
{
    case Success = 'success';

    case RateLimited = 'rate_limited';

    case Unavailable = 'unavailable';

    case AccessDenied = 'access_denied';

    case SkippedCoolingDown = 'skipped_cooling_down';
}

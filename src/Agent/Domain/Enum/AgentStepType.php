<?php

declare(strict_types=1);

namespace App\Agent\Domain\Enum;

enum AgentStepType: string
{
    case Llm = 'llm';

    case Tool = 'tool';
}

<?php

declare(strict_types=1);

namespace App\Agent\Domain\Enum;

enum AgentRunStatus: string
{
    case Running = 'running';

    case Completed = 'completed';

    case Failed = 'failed';

    case GuardStopped = 'guard_stopped';
}

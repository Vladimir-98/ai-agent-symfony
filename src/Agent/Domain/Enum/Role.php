<?php

declare(strict_types=1);

namespace App\Agent\Domain\Enum;

enum Role: string
{
    case User = 'user';

    case Assistant = 'assistant';
}

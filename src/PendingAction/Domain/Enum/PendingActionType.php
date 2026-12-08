<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Enum;

enum PendingActionType: string
{
    case CreateOrder = 'create_order';
}

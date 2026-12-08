<?php

declare(strict_types=1);

namespace App\PendingAction\Domain\Enum;

enum PendingActionStatus: string
{
    case Pending = 'pending';

    case Approved = 'approved';

    case Rejected = 'rejected';
}

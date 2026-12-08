<?php

declare(strict_types=1);

namespace App\Order\Domain\Enum;

enum OrderStatus: string
{
    case NEW = 'new';

    case IN_PROGRESS = 'in_progress';

    case COMPLETED = 'completed';

    case CANCELLED = 'cancelled';

}

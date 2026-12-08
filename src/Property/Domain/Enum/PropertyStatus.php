<?php

declare(strict_types=1);

namespace App\Property\Domain\Enum;

enum PropertyStatus: string
{
    case Sold = 'sold';

    case Active = 'active';

    case Reserved = 'reserved';
}

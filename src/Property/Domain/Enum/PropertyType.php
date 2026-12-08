<?php

declare(strict_types=1);

namespace App\Property\Domain\Enum;

enum PropertyType: string
{
    case House = 'дом';

    case Studio = 'студия';

    case Apartment = 'квартира';

    case Townhouse = 'таунхаус';

    /**
     * Значения для JSON Schema (enum) в описании тулов.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

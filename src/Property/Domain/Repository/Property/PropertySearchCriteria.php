<?php

declare(strict_types=1);

namespace App\Property\Domain\Repository\Property;

use App\Property\Domain\Enum\PropertyType;

final readonly class PropertySearchCriteria
{
    private const int MAX_LIMIT = 10;

    public function __construct(
        public array $embedding,
        public ?int $roomsMin = null,
        public ?int $roomsMax = null,
        public ?int $priceMax = null,
        public ?string $city = null,
        public ?string $district = null,
        public ?int $floorMin = null,
        public ?float $areaMin = null,
        public ?PropertyType $type = null,
        public int $limit = self::MAX_LIMIT,
    )
    {
    }
}

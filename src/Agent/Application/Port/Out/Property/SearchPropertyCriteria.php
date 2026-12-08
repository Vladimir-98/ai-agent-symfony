<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Property;

final readonly class SearchPropertyCriteria
{
    private const int MAX_LIMIT = 10;

    public function __construct(
        public ?int $roomsMin = null,
        public ?int $roomsMax = null,
        public ?int $priceMax = null,
        public ?string $city = null,
        public ?string $district = null,
        public ?int $floorMin = null,
        public ?float $areaMin = null,
        public ?string $type = null,
        public int $limit = self::MAX_LIMIT,
        public ?string $semanticQuery = null,
    )
    {
    }
}

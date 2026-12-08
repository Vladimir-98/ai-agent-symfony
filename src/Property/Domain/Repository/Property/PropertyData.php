<?php

declare(strict_types=1);

namespace App\Property\Domain\Repository\Property;

final readonly class PropertyData
{
    public function __construct(
        public int $id,
        public string $type,
        public int $rooms,
        public float $area,
        public int $floor,
        public int $floorsTotal,
        public string $city,
        public ?string $district,
        public int $price,
        public string $description,
    )
    {
    }
}

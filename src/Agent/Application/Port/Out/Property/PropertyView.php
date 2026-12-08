<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Property;

final readonly class PropertyView
{
    public function __construct(
        public int $id,
        public string $type,
        public ?int $rooms,
        public ?float $area,
        public ?int $floor,
        public ?int $floors_total,
        public ?string $city,
        public ?string $district,
        public ?int $price,
        public string $status,
        public ?string $description,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'status' => $this->status,
            'rooms' => $this->rooms,
            'area' => $this->area,
            'floor' => $this->floor,
            'floors_total' => $this->floors_total,
            'city' => $this->city,
            'district' => $this->district,
            'price' => $this->price,
            'description' => $this->description,
        ];
    }
}

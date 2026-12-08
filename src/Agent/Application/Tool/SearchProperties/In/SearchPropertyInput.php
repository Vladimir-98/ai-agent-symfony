<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\SearchProperties\In;

use App\Agent\Application\Tool\Contract\ToolInputInterface;
use App\Property\Domain\Enum\PropertyType;
use Symfony\Component\Validator\Constraints as Assert;

#[Assert\Expression(
    'this.roomsMin === null or this.roomsMax === null or this.roomsMin <= this.roomsMax',
    message: 'roomsMin cannot be greater than roomsMax.'
)]
final readonly class SearchPropertyInput implements ToolInputInterface
{
    public function __construct(
        #[Assert\Range(min: 0, max: 20)]
        public ?int $roomsMin = null,

        #[Assert\Range(min: 0, max: 20)]
        public ?int $roomsMax = null,

        #[Assert\Range(min: 1, max: 10_000_000_000)]
        public ?int $priceMax = null,

        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 100)]
        public ?string $city = null,

        #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
        #[Assert\Length(max: 100)]
        public ?string $district = null,

        #[Assert\Range(min: 1, max: 200)]
        public ?int $floorMin = null,

        #[Assert\Range(min: 1, max: 10_000)]
        public ?float $areaMin = null,

        public ?PropertyType $type = null,

        #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
        #[Assert\Length(max: 500)]
        public ?string $semanticQuery = null,
    ) {
    }
}

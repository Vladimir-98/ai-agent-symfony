<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\DraftOrder\In;

use App\Agent\Application\Tool\Contract\ToolInputInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class DraftOrderInput implements ToolInputInterface
{
    public function __construct(
        #[Assert\Uuid]
        #[Assert\NotBlank]
        public string $clientUuid,

        #[Assert\NotBlank(normalizer: 'trim')]
        public string $summary,

        #[Assert\Count(min: 1)]
        #[Assert\All([new Assert\Type('integer'), new Assert\Positive()])]
        public array $propertyIds,

        #[Assert\Positive]
        public ?int $rooms = null,

        #[Assert\Positive]
        public ?float $price = null,

        #[Assert\NotBlank(allowNull: true)]
        public ?string $district = null,
    )
    {
    }

    public function getCriteria(): array
    {
        $criteria = [];
        if ($this->rooms !== null) $criteria['rooms'] = $this->rooms;
        if ($this->district !== null) $criteria['district'] = $this->district;
        if ($this->price !== null) $criteria['price'] = $this->price;

        return $criteria;
    }
}

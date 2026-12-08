<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\GetProperty\In;

use App\Agent\Application\Tool\Contract\ToolInputInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class GetPropertyInput implements ToolInputInterface
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\Positive]
        public ?int $id = null,
    ) {
    }
}

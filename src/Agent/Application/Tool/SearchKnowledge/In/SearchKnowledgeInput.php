<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\SearchKnowledge\In;

use App\Agent\Application\Tool\Contract\ToolInputInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class SearchKnowledgeInput implements ToolInputInterface
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 500)]
        public string $query
    )
    {
    }
}

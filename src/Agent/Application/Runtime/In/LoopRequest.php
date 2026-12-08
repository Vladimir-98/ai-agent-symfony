<?php

declare(strict_types=1);

namespace App\Agent\Application\Runtime\In;

use App\Agent\Application\Tool\Dto\ToolDefinition;

/**
 * Контекст одного запуска агента, что именно уйдёт внутрь цикла.
 */
final readonly class LoopRequest
{
    /**
     * @param list<ToolDefinition> $tools
     */
    public function __construct(
        public User $user,
        public Session $session,
        public array $tools,
        public string $system,
    )
    {
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\Exception\Knowledge;

final class KnowledgeDirectoryNotFoundException extends \RuntimeException
{
    const string MESSAGE = 'Knowledge base directory not found.';

    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}

<?php

declare(strict_types=1);

namespace App\LlmGateway\Embedding\Enum;

/**
 * Назначение текста, для которого создаётся эмбеддинг.
 */
enum EmbeddingPurpose: string
{
    case DOCUMENT = 'document';

    case QUERY = 'query';
}

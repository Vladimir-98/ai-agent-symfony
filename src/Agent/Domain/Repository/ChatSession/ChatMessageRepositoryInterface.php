<?php

declare(strict_types=1);

namespace App\Agent\Domain\Repository\ChatSession;

use App\Agent\Domain\Entity\ChatMessage;
use App\Shared\Domain\ValueObject\Session\SessionId;

interface ChatMessageRepositoryInterface
{
    public function create(ChatMessage $message): int;

    /**
     * @param SessionId $sessionUuid
     * @param int $afterId С $afterId = summarizedUpToMessageId это ровно те, что ещё не вошли в резюме
     * @return list<ChatMessage>
     */
    public function findBySessionUuid(SessionId $sessionUuid, int $afterId = 0): array;
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Session\Command\CompressChat;

use App\Agent\Application\Runtime\Message;
use App\Agent\Domain\Entity\ChatMessage;
use App\Agent\Domain\Repository\ChatSession\ChatMessageRepositoryInterface;
use App\Agent\Domain\Repository\ChatSession\ChatSessionRepositoryInterface;
use App\LlmGateway\Exception\LlmException;
use App\LlmGateway\Llm\In\LlmRequest;
use App\LlmGateway\Llm\LlmClientInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use App\Shared\Domain\ValueObject\User\UserId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Сжимает старую часть диалога в резюме и сдвигает закладку.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CompressChatHistoryCommandHandler
{
    public function __construct(
        private ChatSessionRepositoryInterface $sessionRepository,
        private ChatMessageRepositoryInterface $messageRepository,
        private LlmClientInterface $llm,
        private int $keepLast = 6,
        private int $threshold = 14,
    )
    {
    }

    public function __invoke(CompressChatHistoryCommand $command): void
    {
        $sessionUuid = SessionId::fromString($command->sessionUuid);
        $userUuid = UserId::fromString($command->userUuid);
        $session = $this->sessionRepository->findOneByUuidAndUser($sessionUuid, $userUuid);

        if ($session === null) return;

        $messages = $this->messageRepository->findBySessionUuid(
            $sessionUuid,
            $session->getSummarizedUpToMessageId(),
        );

        if (count($messages) <= $this->threshold) return;

        $toCompress = array_slice($messages, 0, count($messages) - $this->keepLast);
        $lastId = end($toCompress)->getId();

        $system = 'Ты составляешь краткие сводки диалогов между менеджером по недвижимости и AI-ассистентом. '
            . 'Пиши сводку на русском языке, обычным текстом, без Markdown, короткими строками. '
            . 'Включай только информацию, которая действительно была озвучена в диалоге. '
            . 'Не добавляй собственных оценок, предположений или выводов. '
            . 'Если какие-либо данные отсутствуют, указывай "не указано".';

        try {
            $response = $this->llm->chat(
                new LlmRequest(
                    messages: [Message::user($this->buildPrompt($session->getSummary(), $toCompress))],
                    system: $system,
                    maxTokens: 900,
                    temperature: 0.0,
                ));
        } catch (LlmException $e) {
            return;
        }

        if (trim($response->text) === '') return;

        $session->applySummary($response->text, $lastId);

        $this->sessionRepository->create($session);
    }

    /**
     * @param list<ChatMessage> $messages
     */
    private function buildPrompt(?string $oldSummary, array $messages): string
    {
        $dialog = '';
        foreach ($messages as $m) {
            $dialog .= $m->getRole()->value . ': ' . $m->getContent() . "\n";
        }

        return "Составь краткую сводку диалога на русском языке: бюджет, состав семьи, пожелания клиента, "
            . "какие объекты недвижимости обсуждались (с указанием ID), какой объект был выбран, "
            . "что запрашивал клиент (например, ипотеку, подготовку сделки), какие расчёты и этапы были озвучены, "
            . "о чём договорились. "
            . "Сохраняй ID объектов и числовые значения точно в том виде, в котором они указаны в диалоге. "
            . "Длинные списки справочной информации (документы, этапы сделки) сокращай до одной строки. "
            . "Максимум 12 строк.\n\n"
            . "Предыдущая сводка (учитывай её и не теряй ранее указанную информацию):\n"
            . ($oldSummary ?? 'нет') . "\n\n"
            . "Новые сообщения:\n"
            . $dialog;
    }
}

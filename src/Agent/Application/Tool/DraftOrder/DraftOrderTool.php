<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\DraftOrder;

use App\Agent\Application\Exception\PendingAction\PendingActionCreationFailedException;
use App\Agent\Application\Port\Out\PendingAction\CreatePendingActionData;
use App\Agent\Application\Port\Out\PendingAction\PendingActionProviderInterface;
use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Contract\ToolInterface;
use App\Agent\Application\Tool\DraftOrder\In\DraftOrderInput;
use App\Agent\Application\Tool\Exception\ToolInvalidArgumentException;
use App\Agent\Application\Tool\ToolDtoFactory;

/**
 * Подготовить заявку на подтверждение менеджером.
 */
final readonly class DraftOrderTool implements ToolInterface
{
    public function __construct(
        private ToolDtoFactory $toolDtoFactory,
        private PendingActionProviderInterface $pendingActionProvider,
    )
    {
    }

    public function getName(): string
    {
        return 'draft_order';
    }

    public function getDescription(): string
    {
        return 'Готовит черновик заказа на выбранные объекты по их id. '
            . 'Заказ не создаётся: черновик ждёт подтверждения менеджера в интерфейсе. '
            . 'Вызывай только по явной просьбе менеджера и только для объектов, найденных в этом диалоге.';
    }

    public function getPrompt(): string
    {
        return <<<'TEXT'
            Заказы:
            - Черновик заявки (заказа) создавай только если менеджер прямо попросил об этом.
            - clientUuid брать только из фактов <client_facts> иначе не вызывай инструмент, а ответь сразу: «Клиент не найден!»
            - Если инструмент вернул status pending_approval, скажи, что черновик нужно подтвердить в интерфейсе. Заказ при этом не создан, никогда не говори обратное.
            - Если инструмент вернул ошибку с понятной причиной (пустое описание, не найдены объекты), исправь аргументы и повтори вызов один раз. Не придумывай id и описание: используй только то, что есть в диалоге.
            - Если повторный вызов тоже не удался или причина не зависит от аргументов (внутренняя ошибка, не найден клиент или сессия), не повторяй вызов. Ответь только: «Сейчас не удалось подготовить черновик». Не упоминай подтверждение и не показывай текст ошибки.
            TEXT;
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'clientUuid' => [
                    'type' => 'string',
                    'description' => 'id клиента в формате uuid'
                ],
                'summary' => [
                    'type' => 'string',
                    'description' => 'Краткое описание заявки, например: двушка до 8 млн, семья с ребёнком',
                ],
                'propertyIds' => [
                    'type' => 'array',
                    'items' => ['type' => 'integer'],
                    'description' => 'id подходящих объектов (минимум один)',
                ],
                'rooms' => ['type' => 'integer', 'description' => 'Критерий клиента: число комнат'],
                'price' => ['type' => 'integer', 'description' => 'Критерий клиента: цена'],
                'district' => ['type' => 'string', 'description' => 'Критерий клиента: район'],
            ],
            'required' => ['clientUuid', 'summary', 'propertyIds'],
        ];
    }

    public function execute(array $arguments, LoopRequest $request): array
    {
        /** @var DraftOrderInput $dto */
        $dto = $this->toolDtoFactory->make(DraftOrderInput::class, $arguments);

        try {
            $this->pendingActionProvider->create(
                new CreatePendingActionData(
                    userUuid: $request->user->uuid,
                    sessionUuid: $request->session->uuid,
                    clientUuid: $dto->clientUuid,
                    summary: $dto->summary,
                    criteria: $dto->getCriteria(),
                    propertyIds: $dto->propertyIds,
                )
            );
        } catch (PendingActionCreationFailedException $e) {
            throw new ToolInvalidArgumentException($e->getMessage(), 0, $e);
        }

        return [
            'status' => 'pending_approval',
            'message' => 'Заявка подготовлена и ожидает подтверждения менеджера.',
        ];
    }
}

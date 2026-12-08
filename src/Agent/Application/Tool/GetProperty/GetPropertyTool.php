<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\GetProperty;

use App\Agent\Application\Exception\Property\PropertyNotFoundException;
use App\Agent\Application\Port\Out\Property\PropertyProviderInterface;
use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Contract\ToolInterface;
use App\Agent\Application\Tool\GetProperty\In\GetPropertyInput;
use App\Agent\Application\Tool\ToolDtoFactory;

/**
 * Получения полной карточки объекта по id.
 */
final readonly class GetPropertyTool implements ToolInterface
{
    public function __construct(
        private ToolDtoFactory $toolDtoFactory,
        private PropertyProviderInterface $propertyProvider,
    )
    {
    }

    public function getName(): string
    {
        return 'get_property';
    }

    public function getDescription(): string
    {
        return 'Возвращает полную информацию об одном объекте недвижимости по его id, '
            . 'включая полное описание и статус. Один вызов на один объект. '
            . 'Если в данных нет нужного поля, так и скажи: данных нет.';
    }

    public function getPrompt(): string
    {
        return <<<'TEXT'
            Детали объекта:
            - Нужны данные нескольких объектов: запроси каждый, который ещё не был получен в этом диалоге.
            - В резюме или истории нет нужной цифры: запроси её по id, не подставляй из памяти.
            TEXT;
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'id' => ['type' => 'integer', 'description' => 'Идентификатор объекта'],
            ],
            'required' => ['id'],
        ];
    }


    public function execute(array $arguments, LoopRequest $request): array
    {
        /** @var GetPropertyInput $dto */
        $dto = $this->toolDtoFactory->make(GetPropertyInput::class, $arguments);

        try {
            $property = $this->propertyProvider->getById($dto->id);
        } catch (PropertyNotFoundException) {
            return [
                'found' => false,
                'hint' => sprintf('Property with id %d not found.', $arguments['id']),
            ];
        }

        return ['found' => true, ...$property->toArray()];
    }
}

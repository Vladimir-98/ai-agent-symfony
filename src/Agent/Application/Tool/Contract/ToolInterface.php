<?php

namespace App\Agent\Application\Tool\Contract;

use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Exception\ToolInvalidArgumentException;
use Throwable;

/**
 * Контракт инструмента (tool)
 */
interface ToolInterface
{
    public function getName(): string;

    /**
     * Описание для модели: что делает тул и когда его использовать.
     * От качества описания напрямую зависит, правильно ли модель выберет тул.
     */
    public function getDescription(): string;

    /**
     * JSON Schema входных аргументов (type: object, properties, required).
     * Передаётся провайдеру через ToolDefinition.
     *
     * @return array<string, mixed>
     */
    public function getInputSchema(): array;

    /**
     * Динамический промпт для каждого тула
     */
    public function getPrompt(): string;

    /**
     * Выполняет тул с аргументами от модели.
     * Результат сериализуется в JSON и возвращается модели как ToolResult.
     *
     * @param array<string, mixed> $arguments Аргументы, присланные моделью (не доверенные данные).
     * @param LoopRequest $request контекст запуска от кода (доверенный), модель его не задаёт
     * @return array<string, mixed>
     * @throws ToolInvalidArgumentException|Throwable
     */
    public function execute(array $arguments, LoopRequest $request): array;
}

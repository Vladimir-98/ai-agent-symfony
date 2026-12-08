<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool\GetTime;

use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Contract\ToolInterface;
use Psr\Clock\ClockInterface;

/**
 * Отладочный инструмент: возвращает текущие дату и время.
 */
final readonly class GetCurrentTimeTool implements ToolInterface
{
    /**
     * @param ClockInterface $clock
     */
    public function __construct(
        private ClockInterface $clock,
    )
    {
    }

    public function getName(): string
    {
        return 'get_current_time';
    }

    public function getDescription(): string
    {
        return 'Возвращает текущую дату и время. Вызывай всегда, когда для ответа нужна '
            . 'дата или время. Не определяй их по памяти и не угадывай.';
    }

    public function getPrompt(): string
    {
        return '';
    }

    /**
     * @return array<string, mixed>
     */
    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => new \stdClass(),
        ];
    }

    /**
     * @param array<string, mixed> $arguments
     * @return array{
     *     iso: string,
     *     timezone: string
     * }
     */
    public function execute(array $arguments, LoopRequest $request): array
    {
        $now = $this->clock->now();

        return [
            'iso' => $now->format(\DATE_ATOM),
            'time' => $now->getTimezone()->getName(),
        ];
    }
}

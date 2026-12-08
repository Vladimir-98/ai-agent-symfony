<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool;

use App\Agent\Application\Runtime\In\LoopRequest;
use App\Agent\Application\Tool\Dto\ToolCall;
use App\Agent\Application\Tool\Dto\ToolResult;
use App\Agent\Application\Tool\Exception\ToolInvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Throwable;

/**
 * Безопасно выполняет вызов тула, запрошенный моделью.
 * Любая проблема превращается в ToolResult с isError = true и текстом,
 * который увидит модель: так она может исправить аргументы и повторить вызов.
 */
final readonly class ToolExecutor
{
    public function __construct(
        private ToolRegistry $registry,
        #[Autowire(service: 'monolog.logger.tool')]
        private LoggerInterface $logger
    )
    {
    }

    public function execute(ToolCall $call, LoopRequest $request): ToolResult
    {
        $tool = $this->registry->find($call->name);
        if ($tool === null || !in_array($call->name, $request->user->allowedTools, true)) {
            return $this->toolResult($call->id, sprintf('Инструмент %s недоступен.', $call->name), true);
        }

        try {
            $data = json_encode(
                $tool->execute($call->arguments, $request),
                \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_THROW_ON_ERROR
            );

            return $this->toolResult($call->id, $data);

        } catch (ToolInvalidArgumentException $e) {

            $this->logger->warning('Вызов инструмента отклонён', [
                'tool' => $call->name,
                'error' => $e->getPrevious()->getMessage(),
            ]);

            return $this->toolResult($call->id, $e->getMessage(), true);

        } catch (Throwable $e) {

            $this->logger->error('Вызов инструмента не удался', [
                'tool' => $call->name,
                'arguments' => $call->arguments,
                'exception' => $e,
            ]);

            return $this->toolResult($call->id, "Внутренняя ошибка.", true);
        }
    }

    private function toolResult(string $callId, string $message, bool $isError = false): ToolResult
    {
        $content = !$isError
            ? "<tool_data>\n{$message}\n</tool_data>"
            : "<tool_error>\n{$message}\n</tool_error>";

        return new ToolResult(
            toolCallId: $callId,
            content: $content,
            isError: $isError
        );
    }
}

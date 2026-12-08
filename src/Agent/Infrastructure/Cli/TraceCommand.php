<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Cli;

use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\GetAgentRunQuery;
use App\Agent\Application\UseCase\AgentRun\Query\GetAgentRun\Out\AgentRunView;
use App\Agent\Domain\Entity\AgentRun;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use DomainException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

/**
 * Печатает в консоль все шаги запуска агента по run_id.
 *
 * Тонкий адаптер: отправляет Query в шину и форматирует результат.
 */
#[AsCommand(name: self::TRACE_RUN, description: 'Показать трассу запуска агента по run_id')]
final class TraceCommand extends Command
{
    private const string TRACE_RUN = 'trace:run';

    private const int CUT = 120;

    public function __construct(private readonly QueryBusInterface $queryBus)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('uuid', null,InputOption::VALUE_REQUIRED, 'UUID запуска агента');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $uuid = (string)$input->getOption('uuid');

        if (!UuidV7::isValid($uuid)) {
            $io->error('Некорректный UUID.');

            return Command::FAILURE;
        }

        try {
            /** @var AgentRunView $trace */
            $trace = $this->queryBus->ask(new GetAgentRunQuery($uuid));
        } catch (DomainException $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->title('Run ' . $trace->runUuid);
        $io->definitionList(
            ['Статус' => $trace->status],
            ['Менеджер' => $trace->manager],
            ['Начало' => $trace->startedAt],
            ['Токены (in/out)' => $trace->inputTokens . ' / ' . $trace->outputTokens],
            ['Стоимость' => '$' . number_format($trace->costUsd, 6)],
            ['Причина сбоя' => $trace->failureReason ?? '-'],
        );

        $io->table(
            ['#', 'Тип', 'Имя', 'Токены', 'мс', 'Ошибка', 'Вход', 'Выход'],
            array_map(fn($s) => [
                $s->position,
                $s->type,
                $s->name,
                ($s->inputTokens ?? 0) . '/' . ($s->outputTokens ?? 0),
                $s->durationMs,
                $s->isError ? ($s->errorMessage ?? 'да') : '-',
                $this->cut(json_encode($s->input, JSON_UNESCAPED_UNICODE) ?: ''),
                $this->cut($s->output ?? ''),
            ], $trace->steps),
        );

        return Command::SUCCESS;
    }

    private function cut(string $text): string
    {
        $text = str_replace("\n", ' ', $text);

        return mb_strlen($text) > self::CUT ? mb_substr($text, 0, self::CUT) . '…' : $text;
    }
}

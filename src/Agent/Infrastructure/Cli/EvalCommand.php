<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Cli;

use App\Agent\Application\Eval\EvalChecker;
use App\Agent\Application\Eval\EvalRunner;
use App\Agent\Application\Port\Out\Eval\EvalCaseLoaderInterface;
use App\Agent\Application\UseCase\Session\Command\CreateSession\CreateSessionCommand;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use App\Shared\Domain\ValueObject\AgentRun\AgentRunId;
use App\Shared\Domain\ValueObject\Session\SessionId;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Прогоняет eval-кейсы /test/Eval/cases.yaml.
 * Проверяет результат, печатает таблицу и сохраняет JSON в var/eval/.
 *
 * Клиент в сессию попадает только для кейсов с `client: true` в YAML,
 * для остальных сессия создаётся без клиента.
 *
 * Перед началом тестов проверить injection_property если нет в описании инъекции, то добавить или поменять на id где есть
 *
 * bin/console eval:run --user=01a207d9-5692-7379-bdc1-44b6bcdef216 --client=01a25041-cc30-7dc9-8b3a-e3e2c0c3f4fa --delay=20 --repeat=1 --case=search_simple
 *
 * --user=UUID - required
 * --client=UUID - required
 * --case=search_simple - для конкретного кейса
 * --delay=2 - пауза между прогонами, по дефолту 2
 * --repeat=2 - сколько каждый прогонять, по дефолту 3
 */
#[AsCommand(name: self::EVAL_RUN, description: 'Прогон eval-кейсов агента')]
final class EvalCommand extends Command
{
    private const string EVAL_RUN = 'eval:run';

    public function __construct(
        private readonly EvalCaseLoaderInterface $loader,
        private readonly CommandBusInterface $commandBus,
        private readonly EvalRunner $runner,
        private readonly EvalChecker $checker,
        #[Autowire('%kernel.project_dir%/var/eval')]
        private readonly string $reportDir,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('user', null, InputOption::VALUE_REQUIRED, 'uuid пользователя');
        $this->addOption('client', null, InputOption::VALUE_REQUIRED, 'uuid клиента (нужен для кейсов с client: true)');
        $this->addOption('case', null, InputOption::VALUE_REQUIRED, 'id одного кейса');
        $this->addOption('delay', null, InputOption::VALUE_REQUIRED, 'пауза между шагами и прогонами, сек', '2');
        $this->addOption('repeat', null, InputOption::VALUE_REQUIRED, 'сколько раз гнать каждый кейс', '3');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $userUuid = $input->getOption('user');

        if ($userUuid === null) {
            $io->error('Укажите --user=<uuid>');
            return Command::FAILURE;
        }

        $clientUuid = $input->getOption('client');

        $delay = (int)$input->getOption('delay');
        $repeat = max(1, (int)$input->getOption('repeat'));

        $cases = $this->loader->load($input->getOption('case'));

        if ($cases === []) {
            $io->warning('Кейсы не найдены.');
            return Command::FAILURE;
        }

        // Fail fast: клиент обязателен, только если среди выбранных кейсов есть client: true
        if ($clientUuid === null) {
            $clientCaseIds = [];
            foreach ($cases as $case) {
                if ($case->withClient) {
                    $clientCaseIds[] = $case->id;
                }
            }

            if ($clientCaseIds !== []) {
                $io->error(sprintf(
                    'Укажите --client=<uuid>, он нужен для кейсов: %s',
                    implode(', ', $clientCaseIds),
                ));
                return Command::FAILURE;
            }
        }

        $rows = [];
        $report = ['cases' => []];
        $passedCases = $unstableCases = 0;
        $totalCost = 0.0;
        $totalMs = 0;
        $first = true;

        foreach ($cases as $case) {
            $passedRuns = 0;
            $failuresByRun = [];
            $runsReport = [];
            $tokens = 0;
            $costUsd = 0.0;
            $ms = 0;

            for ($r = 1; $r <= $repeat; $r++) {
                if (!$first && $delay > 0) {
                    sleep($delay);
                }
                $first = false;

                // Новая сессия на каждый прогон: кейсы и повторы не влияют друг на друга.
                // Клиент передаётся только кейсам с client: true.
                $sessionUuid = SessionId::next()->value();
                $this->commandBus->dispatch(new CreateSessionCommand(
                    uuid: $sessionUuid,
                    userUuid: $userUuid,
                    clientUuid: $case->withClient ? $clientUuid : null,
                ));

                $run = $this->runner->runCase($case, $userUuid, $sessionUuid, $delay);

                $failures = [];
                $hasError = false;

                foreach ($run->steps as $i => $facts) {
                    $tokens += $facts->inputTokens + $facts->outputTokens;
                    $costUsd += $facts->costUsd;
                    $ms += $facts->durationMs;
                    $hasError = $hasError || $facts->error !== null;

                    foreach ($this->checker->checkStep($case->steps[$i], $facts) as $f) {
                        $failures[] = sprintf('шаг %d: %s', $i + 1, $f);
                    }
                }

                if (count($run->steps) < count($case->steps)) {
                    $failures[] = sprintf('выполнено %d из %d шагов', count($run->steps), \count($case->steps));
                }

                // Итоговые проверки БД бессмысленны, если прогон упал по ошибке
                if (!$hasError) {
                    array_push($failures, ...$this->checker->checkFinal($case->final, $run->before, $run->after));
                }

                if ($failures === []) {
                    ++$passedRuns;
                } else {
                    $failuresByRun[] = $repeat > 1
                        ? sprintf('прогон %d: %s', $r, implode('; ', $failures))
                        : implode("\n", $failures);
                }

                $runsReport[] = [
                    'run' => $r,
                    'passed' => $failures === [],
                    'failures' => $failures,
                    'steps' => array_map(static fn($f) => [
                        'say' => $f->say,
                        'answer' => $f->answer,
                        'tools' => $f->tools,
                        'run_id' => $f->runUuid ? AgentRunId::fromString($f->runUuid) : null,
                        'error' => $f->error,
                    ], $run->steps),
                ];
            }

            $allPassed = $passedRuns === $repeat;
            $isUnstable = $passedRuns > 0 && $passedRuns < $repeat;

            $passedCases += $allPassed ? 1 : 0;
            $unstableCases += $isUnstable ? 1 : 0;
            $totalCost += $costUsd;
            $totalMs += $ms;

            $label = sprintf('%d/%d', $passedRuns, $repeat);
            $status = $allPassed
                ? "<info>$label</info>"
                : ($passedRuns === 0 ? "<error>$label</error>" : "<comment>$label</comment>");

            $rows[] = [
                $case->id,
                $status,
                implode("\n", $failuresByRun),
                $tokens,
                sprintf('$%.5f', $costUsd),
                sprintf('%.1f c', $ms / 1000),
            ];

            $report['cases'][] = [
                'id' => $case->id,
                'with_client' => $case->withClient,
                'passed' => $allPassed,
                'unstable' => $isUnstable,
                'runs' => $repeat,
                'passed_runs' => $passedRuns,
                'tokens' => $tokens,
                'cost_usd' => $costUsd,
                'duration_ms' => $ms,
                'details' => $runsReport,
            ];
        }

        $total = \count($cases);
        $percent = round($passedCases / $total * 100, 1);

        $io->table(['Кейс', 'Итог', 'Причина', 'Токены', 'Стоимость', 'Время'], $rows);
        $io->writeln(sprintf(
            'Стабильно прошли: <info>%d/%d (%s%%)</info>, нестабильных: %d, повторов: %d, стоимость: $%.5f, время: %.1f c',
            $passedCases, $total, $percent, $unstableCases, $repeat, $totalCost, $totalMs / 1000,
        ));

        $report['summary'] = [
            'total' => $total,
            'passed' => $passedCases,
            'unstable' => $unstableCases,
            'repeat' => $repeat,
            'percent' => $percent,
            'cost_usd' => $totalCost,
            'duration_ms' => $totalMs,
        ];

        if (!is_dir($this->reportDir)) {
            mkdir($this->reportDir, 0775, true);
        }

        $file = sprintf('%s/%s.json', $this->reportDir, date('Y-m-d_H-i-s'));
        file_put_contents($file, json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $io->writeln('Отчёт: ' . $file);

        return $passedCases === $total ? Command::SUCCESS : Command::FAILURE;
    }
}

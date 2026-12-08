<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Cli;

use App\Agent\Application\Runtime\LoopRunner;
use App\Agent\Application\UseCase\Session\Command\CreateSession\CreateSessionCommand;
use App\LlmGateway\Exception\LlmException;
use App\Shared\Application\Port\In\Messenger\CommandBusInterface;
use App\Shared\Domain\ValueObject\Session\SessionId;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Throwable;

/**
 * Консольный чат с агентом
 */
#[AsCommand(
    name: self::AGENT_RUN,
    description: 'Чат с агентом через Loop (с выводом вызовов тулов)')
]
final class AgentCommand extends Command
{
    private const string AGENT_RUN = 'agent:run';

    public function __construct(
        private readonly LoopRunner $loopRunner,
        private readonly CommandBusInterface $commandBus,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('user', null, InputOption::VALUE_REQUIRED, 'uuid пользователя');
        $this->addOption('session', null, InputOption::VALUE_REQUIRED, 'uuid сессия');
        $this->addOption('client', null, InputOption::VALUE_REQUIRED, 'uuid клиента для новой сессии');

        $this->addArgument('profile', InputArgument::OPTIONAL, 'Посмотреть в profile', '--profile');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->writeln('Чат с агентом. Для выхода введите "exit".');

        $userUuid = $input->getOption('user');
        $clientUuid = $input->getOption('client');
        $sessionUuid = $input->getOption('session');

        if ($userUuid === null) {
            $io->error('Укажите --user=<uuid>');
            return Command::FAILURE;
        }

        if ($sessionUuid === null) {
            $sessionUuid = SessionId::next()->value();
            $this->commandBus->dispatch(new CreateSessionCommand($sessionUuid, $userUuid, $clientUuid));
        } else {
            $sessionUuid = SessionId::fromString($sessionUuid)->value();
        }

        while (true) {
            $message = trim((string)$io->ask('Вы'));

            if ($message === '') continue;

            if (in_array(mb_strtolower($message), ['exit', 'quit'], true)) {
                return Command::SUCCESS;
            }

            try {

                $response = $this->loopRunner->ask($userUuid, $message, $sessionUuid);

            } catch (LlmException $e) {

                $io->error('Модель недоступна: ' . $e->getMessage());
                continue;

            } catch (Throwable $e) {
                $io->error('Внутренняя ошибка: ' . $e->getMessage());
                continue;
            }

            $io->writeln('');

            $io->writeln('<info>Агент:</info> ' . $response->text);

            if (!$response->completed) {
                $io->warning('Запуск остановлен ограничителем.');
            }

            $io->writeln('');
        }
    }
}

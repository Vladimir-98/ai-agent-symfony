<?php

declare(strict_types=1);

namespace App\Agent\Application\Guard\Budget;

use App\Agent\Application\Guard\Exception\GuardException;
use App\Agent\Application\Guard\GuardInterface;
use App\Agent\Application\Runtime\In\User;
use App\Agent\Application\Runtime\LoopContext;
use App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage\GetDailyLlmUsageQuery;
use App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage\Out\GetDailyLlmUsageView;
use App\Shared\Application\Port\In\Messenger\QueryBusInterface;

/**
 * Не пускает к модели, если исчерпан дневной бюджет LLM.
 */
final readonly class UserBudgetGuard implements GuardInterface
{
    public function __construct(
        private QueryBusInterface $queryBus
    )
    {
    }

    public function getName(): string
    {
        return 'user_budget_guard';
    }

    /**
     * @throws GuardException
     */
    public function check(LoopContext $loopContext, User $user): void
    {
        /** @var GetDailyLlmUsageView $spent */
        $spent = $this->queryBus->ask(
            new GetDailyLlmUsageQuery(
                userUuid: $user->uuid,
                dayStart: new \DateTimeImmutable('today')->format(DATE_ATOM),
            )
        );

        $limit = $user->dailyBudget;

        if ($spent->cost >= $limit) {
            throw new GuardException(sprintf(
                'Дневной лимит LLM исчерпан: потрачено %.2f USD из %.2f USD. Продолжение недоступно до завтра.',
                $spent->cost,
                $limit,
            ));
        }
    }
}

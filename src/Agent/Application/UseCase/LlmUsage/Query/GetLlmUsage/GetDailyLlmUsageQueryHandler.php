<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage;

use App\Agent\Application\UseCase\LlmUsage\Query\GetLlmUsage\Out\GetDailyLlmUsageView;
use App\Agent\Domain\Repository\LlmUsage\LlmUsageRepositoryInterface;
use App\Shared\Domain\ValueObject\User\UserId;
use DateTimeImmutable;
use Doctrine\DBAL\Exception;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler('query.bus')]
final readonly class GetDailyLlmUsageQueryHandler
{
    public function __construct(
        private LlmUsageRepositoryInterface $llmRepository,
    )
    {
    }

    /**
     * @throws Exception
     */
    public function __invoke(GetDailyLlmUsageQuery $query): GetDailyLlmUsageView
    {
        $cost = $this->llmRepository->getCostSince(
            userUuid: UserId::fromString($query->userUuid),
            since: DateTimeImmutable::createFromFormat(DATE_ATOM, $query->dayStart)
        );

        return new GetDailyLlmUsageView($cost);
    }
}

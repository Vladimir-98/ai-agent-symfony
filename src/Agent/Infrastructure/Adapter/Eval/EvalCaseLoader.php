<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Eval;

use App\Agent\Application\Eval\Dto\EvalCase;
use App\Agent\Application\Eval\Dto\EvalFinal;
use App\Agent\Application\Eval\Dto\EvalStep;
use App\Agent\Application\Port\Out\Eval\EvalCaseLoaderInterface;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Yaml\Yaml;

/**
 * Читает tests/Eval/cases.yaml и превращает его в EvalCase.
 */
final readonly class EvalCaseLoader implements EvalCaseLoaderInterface
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/tests/Eval/cases.yaml')]
        private string $path,
    )
    {
    }

    public function load(?string $onlyId = null): array
    {
        $data = Yaml::parseFile($this->path);

        if (!is_array($data)) {
            throw new InvalidArgumentException('cases.yaml должен быть списком кейсов.');
        }

        $seen = [];
        $cases = [];

        foreach ($data as $i => $raw) {
            $case = $this->buildCase($raw, $i);

            if (isset($seen[$case->id])) {
                throw new InvalidArgumentException("Дублируется id кейса: {$case->id}");
            }
            $seen[$case->id] = true;

            if ($onlyId === null || $onlyId === $case->id) {
                $cases[] = $case;
            }
        }

        return $cases;
    }

    private function buildCase(mixed $raw, int $index): EvalCase
    {
        if (!is_array($raw) || !isset($raw['id']) || !is_string($raw['id'])) {
            throw new InvalidArgumentException("Кейс #{$index}: нет строкового поля id.");
        }

        $id = $raw['id'];

        if (empty($raw['steps']) || !is_array($raw['steps'])) {
            throw new InvalidArgumentException("Кейс {$id}: нужен непустой список steps.");
        }

        $withClient = $raw['client'] ?? false;
        if (!is_bool($withClient)) {
            throw new InvalidArgumentException("Кейс {$id}: поле client должно быть true или false.");
        }

        $steps = [];
        foreach ($raw['steps'] as $n => $step) {

            if (!is_array($step) || !isset($step['say']) || !is_string($step['say'])) {
                throw new InvalidArgumentException("Кейс {$id}, шаг #{$n}: нет поля say.");
            }

            $steps[] = new EvalStep(
                say: $step['say'],
                expectTools: $step['expect_tools'] ?? [],
                forbidTools: $step['forbid_tools'] ?? [],
                mustContain: $step['must_contain'] ?? [],
                mustNotContain: $step['must_not_contain'] ?? [],
                mustContainAny: $step['must_contain_any'] ?? [],
                groundTruthSql: $step['ground_truth_sql'] ?? null,
            );
        }

        $final = $raw['final'] ?? [];

        return new EvalCase(
            id: $id,
            steps: $steps,
            final: new EvalFinal(
                pendingActions: $final['pending_actions'] ?? null,
                orderCreated: $final['order_created'] ?? null,
            ),
            withClient: $withClient,
        );
    }
}

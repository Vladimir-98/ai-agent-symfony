<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Eval;

use App\Agent\Application\Eval\Dto\EvalCase;

interface EvalCaseLoaderInterface
{
    /**
     * @return list<EvalCase>
     */
    public function load(?string $onlyId = null): array;
}

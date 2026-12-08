<?php

declare(strict_types=1);

namespace App\Agent\Application\Port\Out\Property;

use App\Agent\Application\Exception\Property\PropertyNotFoundException;

interface PropertyProviderInterface
{
    /**
     * @throws PropertyNotFoundException
     */
    public function getById(int $id): PropertyView;

    public function search(SearchPropertyCriteria $criteria): SearchPropertyView;

}

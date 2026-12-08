<?php

declare(strict_types=1);

namespace App\Agent\Application\Exception\Property;

final class PropertyNotFoundException extends \DomainException
{
    public const string MESSAGE = 'Property not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}

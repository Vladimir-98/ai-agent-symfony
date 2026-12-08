<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\DependencyInjection\Compiler;

use App\Shared\Infrastructure\Http\Error\Exception\ExceptionRegistry;
use LogicException;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class ExceptionCompilerPass implements CompilerPassInterface
{
    private const string PARAMETER_PREFIX = 'exceptions.';

    public function process(ContainerBuilder $container): void
    {
        $exceptions = [];

        foreach ($container->getParameterBag()->all() as $name => $value) {
            if (!str_starts_with($name, self::PARAMETER_PREFIX)) {
                continue;
            }

            if (!is_array($value)) {
                throw new LogicException(sprintf('Parameter "%s" must be an array.', $name));
            }

            $duplicates = array_intersect_key($exceptions, $value);

            if ($duplicates !== []) {
                throw new LogicException(sprintf(
                    'Parameter "%s" redeclares exceptions: %s.',
                    $name,
                    implode(', ', array_keys($duplicates)),
                ));
            }

            $exceptions += $value;
        }

        $container->getDefinition(ExceptionRegistry::class)->setArgument(0, $exceptions);
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\Tool;

use App\Agent\Application\Tool\Contract\ToolInputInterface;
use App\Agent\Application\Tool\Exception\ToolInvalidArgumentException;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final readonly class ToolDtoFactory
{
    public function __construct(
        private DenormalizerInterface $serializer,
        private ValidatorInterface $validator,
    )
    {
    }

    /**
     * @param class-string $dtoClass
     * @param array $arguments
     * @return ToolInputInterface
     * @throws ToolInvalidArgumentException
     */
    public function make(string $dtoClass, array $arguments): ToolInputInterface
    {
        try {
            $dto = $this->serializer->denormalize($arguments, $dtoClass, null, [
                AbstractNormalizer::ALLOW_EXTRA_ATTRIBUTES => false,
            ]);
        } catch (ExceptionInterface $e) {
            throw new ToolInvalidArgumentException('Invalid tool arguments.', 0, $e);
        }

        $violations = $this->validator->validate($dto);

        if ($violations->count() > 0) {
            $messages = [];
            foreach ($violations as $violation) {
                $messages[] = $violation->getPropertyPath() . ': ' . $violation->getMessage();
            }

            throw new ToolInvalidArgumentException(implode('; ', $messages));
        }

        return $dto;
    }
}

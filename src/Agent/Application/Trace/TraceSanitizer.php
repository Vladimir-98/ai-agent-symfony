<?php

declare(strict_types=1);

namespace App\Agent\Application\Trace;

/**
 * Готовит данные шага к записи в трассу: маскирует персональные данные
 * и обрезает слишком длинное.
 */
final readonly class TraceSanitizer
{
    private const string PHONE_PATTERN = '/\+?\d[\d\s().\-]{7,}\d/u';
    private const string EMAIL_PATTERN = '/[\p{L}\d._%+\-]+@[\p{L}\d.\-]+\.\p{L}{2,}/u';
    private const array SENSITIVE_KEYS = ['phone', 'email', 'telephone', 'tel'];

    /**
     * @param int $maxTextLength
     * @param int $maxArrayLength
     */
    public function __construct(
        private int $maxTextLength = 4000,
        private int $maxArrayLength = 4000,
    )
    {
    }

    /**
     * Маскирует и обрезает строку.
     *
     * @return array{0: string, 1: bool}
     */
    public function text(string $text): array
    {
        $masked = $this->maskText($text);

        if (mb_strlen($masked) <= $this->maxTextLength) {
            return [$masked, false];
        }

        return [mb_substr($masked, 0, $this->maxTextLength), true];
    }

    /**
     * Маскирует и обрезает массив (аргументы тула).
     * Если JSON не помещается в лимит, массив заменяется
     * одним ключом `_truncated` с началом JSON: структура теряется, зато
     * в колонку json всегда ложится валидное значение.
     *
     * @param array<string, mixed> $data
     * @return array{
     *     0: array<string, mixed>,
     *     1: bool
     * }
     */
    public function array(array $data): array
    {
        $masked = $this->maskArray($data);
        $json = json_encode($masked, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);

        if ($json === false || mb_strlen($json) <= $this->maxArrayLength) {
            return [$masked, false];
        }

        return [['_truncated' => mb_substr($json, 0, $this->maxArrayLength)], true];
    }

    /**
     * Заменяет телефоны и email внутри произвольного текста.
     */
    private function maskText(string $text): string
    {
        $text = preg_replace(self::EMAIL_PATTERN, '[email]', $text) ?? $text;

        return preg_replace(self::PHONE_PATTERN, '[phone]', $text) ?? $text;
    }

    /**
     * Рекурсивно обходит массив: значения чувствительных ключей прячет целиком,
     * строки внутри прогоняет через maskText.
     */
    private function maskArray(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && in_array(mb_strtolower($key), self::SENSITIVE_KEYS, true)) {
                $result[$key] = '[hidden]';
            } elseif (is_array($value)) {
                $result[$key] = $this->maskArray($value);
            } elseif (is_string($value)) {
                $result[$key] = $this->maskText($value);
            } else {
                $result[$key] = $value;
            }
        }
        return $result;
    }
}

<?php

declare(strict_types=1);

namespace App\Agent\Application\UseCase\Knowledge\Service;

/**
 * Режет markdown-статью на смысловые чанки по заголовкам второго уровня.
 * Слишком длинный раздел дополнительно делится по абзацам.
 */
final class DocumentChunker
{
    /** @return list<array{heading: string, content: string}> */
    public function chunk(string $markdown, string $defaultHeading, int $maxChars = 1200): array
    {
        $sections = preg_split('/^(?=##\s)/m', trim($markdown), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $chunks = [];
        foreach ($sections as $section) {

            if (str_starts_with($section, '## ')) {
                [$line, $body] = array_pad(explode("\n", $section, 2), 2, '');
                $heading = trim(ltrim($line, '# '));
            } else {
                $heading = $defaultHeading;
                $body = $section;
            }

            foreach ($this->splitLong(trim($body), $maxChars) as $part) {
                $chunks[] = ['heading' => $heading, 'content' => $part];
            }
        }

        return $chunks;
    }

    /** @return list<string> */
    private function splitLong(string $text, int $max): array
    {
        if ($text === '') return [];

        if (mb_strlen($text) <= $max) {
            return [$text];
        }

        $parts = [];
        $current = '';
        foreach (preg_split('/\n{2,}/', $text) as $paragraph) {
            if ($current !== '' && mb_strlen($current . $paragraph) > $max) {
                $parts[] = trim($current);
                $current = '';
            }
            $current .= $paragraph . "\n\n";
        }

        return $current === '' ? $parts : [...$parts, trim($current)];
    }
}

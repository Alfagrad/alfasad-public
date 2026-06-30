<?php

namespace App\Support;

class Highlight
{
    public function call(string $text, array|string $words): string
    {
        if (!is_array($words)) {
            $words = explode(' ', $words);
        }

        $words = array_filter($words);

        if (count($words) <= 0) {
            return $text;
        }

        $words = array_filter($words);
        $escapedWords = array_map(fn($word) => preg_quote($word, '/'), $words);

        $pattern = '/(' . implode('|', $escapedWords) . ')/iu';

        return preg_replace_callback($pattern, function ($matches) {
            return '<span class="text-main">' . e($matches[1]) . '</span>';
        }, e($text));
    }
}

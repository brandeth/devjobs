<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rejects text containing a word from config/blocklist.php. Matches whole words,
 * ignoring case and common letter swaps ("sh1t", "$hit"), so "Scunthorpe" and
 * "assistant" pass. Entries ending in "*" also match longer words ("fuck*" matches
 * "fucking"). It's easy to get around, so it's a second line of defence: in demo
 * mode, what visitors write is never shown to anyone else anyway.
 */
class NoBlockedWords implements ValidationRule
{
    private const SWAPS = ['0' => 'o', '1' => 'i', '!' => 'i', '3' => 'e', '4' => 'a', '@' => 'a', '5' => 's', '$' => 's', '7' => 't'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $text = strtr(mb_strtolower($value), self::SWAPS);

        if (preg_match(self::pattern(), $text) === 1) {
            $fail(__('The :attribute contains words that aren’t allowed.'));
        }
    }

    private static function pattern(): string
    {
        static $pattern = null;

        return $pattern ??= '/(?<![\p{L}\p{N}])(?:'.collect(config()->array('blocklist.words'))
            ->map(fn (mixed $word): string => (string) $word)
            ->map(fn (string $word): string => str_ends_with($word, '*')
                ? preg_quote(substr($word, 0, -1), '/').'[\p{L}\p{N}]*'
                : preg_quote($word, '/'))
            ->implode('|').')(?![\p{L}\p{N}])/u';
    }
}

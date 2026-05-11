<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * UNIT V: Custom validation rule.
 *
 * Laravel lets us move reusable validation logic into Rule classes.
 * This rule keeps demo/contact messages free from obvious spam words.
 */
class NoSpamWords implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $blockedWords = ['spam', 'fake offer', 'lottery'];
        $text = strtolower((string) $value);

        foreach ($blockedWords as $word) {
            if (str_contains($text, $word)) {
                $fail('The :attribute contains blocked promotional text.');
            }
        }
    }
}

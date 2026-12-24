<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Refuses HTML/BBCode links, and more plain links than a genuine message needs.
 */
class NoSpamLinks implements ValidationRule
{
    public function __construct(private int $max = 0) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        if (preg_match('/<\s*(a|script|iframe|img)\b|\[(url|link)\b/i', $value)) {
            $fail('Please remove HTML code from your message.');
        } elseif (preg_match_all('~https?://|\bwww\.~i', $value) > $this->max) {
            $fail($this->max ? "Please include no more than {$this->max} links." : 'Please remove the link from this field.');
        }
    }
}

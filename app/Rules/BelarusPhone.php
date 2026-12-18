<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BelarusPhone implements ValidationRule
{
    public static function normalize(?string $value): ?string
    {
        return $value === null ? null : preg_replace('/[\s\-()]/', '', $value);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^\+375\d{9}$/', $value)) {
            $fail('Телефон должен быть в формате +375xxXXXXXXX.');
        }
    }
}

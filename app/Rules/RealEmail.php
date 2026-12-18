<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RealEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $valid = is_string($value)
            && filter_var($value, FILTER_VALIDATE_EMAIL) !== false
            && preg_match('/^[^@\s]+@[^@\s]+\.[A-Za-z]{2,}$/', $value) === 1;

        if (! $valid) {
            $fail('Введите корректный e-mail, например name@gmail.com.');
        }
    }
}

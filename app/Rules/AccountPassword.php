<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AccountPassword implements ValidationRule
{
    private const COMMON = [
        'password1234', 'password12345', 'password123456', 'passwordpassword',
        'admin12345678', 'administrator', 'administrator123', 'qwerty123456',
        'qwertyuiopasdf', 'qwertyuiop123', 'iloveyou1234', 'letmein123456',
        'changeme1234', 'welcome12345', 'campusbooking', 'campusbooking123',
        'katasandi1234', '123456789012', '1234567890123456', '987654321098',
        'abc123abc123', 'abcdef123456', 'abcdefghijkl',
    ];

    public static function rules(): array
    {
        return ['required', 'string', 'max:128', 'confirmed', Password::min(12), new self];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }
        $normalized = preg_replace('/[^a-z0-9]/', '', Str::lower($value));
        if (in_array($normalized, self::COMMON, true) || preg_match('/^(.{1,4})\1{2,}$/sD', $value)) {
            $fail('Pilih kata sandi yang tidak mudah ditebak.');
        }
    }
}

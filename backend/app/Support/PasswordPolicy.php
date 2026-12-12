<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

final class PasswordPolicy
{
    /** @return array<int, Password|string> */
    public static function rules(): array
    {
        return ['required', 'string', 'confirmed', Password::min(8)->max(12)->mixedCase()->numbers()->symbols()];
    }
}

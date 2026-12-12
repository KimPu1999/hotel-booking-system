<?php

namespace Tests\Unit;

use App\Support\PasswordPolicy;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    public function test_valid_boundaries_and_confirmation(): void
    {
        foreach ([8, 9, 10, 11, 12] as $length) {
            $password = 'Aa1!'.str_repeat('x', $length - 4);
            $this->assertFalse(Validator::make(['password' => $password, 'password_confirmation' => $password], ['password' => PasswordPolicy::rules()])->fails());
        }
        $this->assertTrue(Validator::make(['password' => 'Aa1!xx', 'password_confirmation' => 'Aa1!xx'], ['password' => PasswordPolicy::rules()])->fails());
        $this->assertTrue(Validator::make(['password' => 'Aa1!'.str_repeat('x', 9), 'password_confirmation' => 'Aa1!'.str_repeat('x', 9)], ['password' => PasswordPolicy::rules()])->fails());
        $this->assertTrue(Validator::make(['password' => 'Aa1!xxxx', 'password_confirmation' => 'Aa1!yyyy'], ['password' => PasswordPolicy::rules()])->fails());
    }

    public function test_complexity_requirements_are_enforced(): void
    {
        foreach (['abcdefgh', 'ABCDEFGH', 'Abcdefgh', 'Abcdefg1'] as $password) {
            $this->assertTrue(Validator::make(['password' => $password, 'password_confirmation' => $password], ['password' => PasswordPolicy::rules()])->fails());
        }
    }
}

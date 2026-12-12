<?php

namespace App\Services;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class AdminMfaService
{
    public function __construct(private readonly Google2FA $google2fa) {}

    public function setup(User $user): array
    {
        $secret = $user->mfa_secret ?: $this->google2fa->generateSecretKey(32);
        if (! $user->mfa_secret) $user->forceFill(['mfa_secret' => $secret])->save();
        return ['secret' => $secret, 'otpauth_url' => $this->google2fa->getQRCodeUrl('LUXORA', $user->email, $secret)];
    }

    public function confirm(User $user, string $code): array
    {
        abort_unless($user->mfa_secret && $this->google2fa->verify($code, $user->mfa_secret, 1), 422, 'Invalid MFA code.');
        $recovery = collect(range(1, 8))->map(fn () => strtoupper(bin2hex(random_bytes(5))))->all();
        $user->forceFill(['mfa_enabled_at' => now(), 'mfa_failed_attempts' => 0, 'mfa_recovery_code_hashes' => array_map(fn ($code) => password_hash($code, PASSWORD_DEFAULT), $recovery)])->save();
        return ['recovery_codes' => $recovery];
    }

    public function verify(User $user, string $code): bool
    {
        if (! $user->mfa_secret || ($user->mfa_locked_until && now()->lessThan($user->mfa_locked_until))) return false;
        $step = $this->google2fa->verify($code, $user->mfa_secret, 1, null, $user->mfa_last_totp_step);
        if (! $step) {
            $attempts = $user->mfa_failed_attempts + 1;
            $user->forceFill(['mfa_failed_attempts' => $attempts, 'mfa_locked_until' => $attempts >= config('admin.mfa_max_attempts') ? now()->addMinutes(10) : null])->save();
            return false;
        }
        $user->forceFill(['mfa_failed_attempts' => 0, 'mfa_locked_until' => null, 'mfa_last_totp_step' => $step])->save();
        return true;
    }

    public function useRecoveryCode(User $user, string $code): bool
    {
        $hashes = $user->mfa_recovery_code_hashes ?: [];
        foreach ($hashes as $index => $hash) if (password_verify(strtoupper(trim($code)), $hash)) { unset($hashes[$index]); $user->forceFill(['mfa_recovery_code_hashes' => array_values($hashes)])->save(); return true; }
        return false;
    }
}

<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Support\PasswordPolicy;
use Illuminate\Support\Facades\Validator;

Artisan::command('luxora:status', function (): void {
    $this->info('LUXORA application console is available.');
})->purpose('Report LUXORA console availability');

Artisan::command('luxora:create-super-admin', function (): void {
    $email = strtolower(trim($this->ask('Administrator email')));
    $name = trim($this->ask('Administrator name', 'Platform Super Admin'));
    $password = $this->secret('Password (8–12 characters, mixed case, number, special character)');
    $confirmation = $this->secret('Confirm password');

    $validation = Validator::make(['password' => $password, 'password_confirmation' => $confirmation], ['password' => PasswordPolicy::rules()]);
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $validation->fails()) {
        $this->error('A valid email and matching password of 8–12 characters with upper/lowercase, number, and special character are required.');
        return;
    }
    if (User::where('email', $email)->exists()) {
        $this->error('An account with that email already exists.');
        return;
    }

    if (User::where('platform_role', 'super_admin')->where('status', 'active')->exists() && ! $this->confirm('An active Platform Super Admin already exists. Create an additional one?', false)) {
        $this->warn('No administrator was created.');
        return;
    }

    DB::transaction(function () use ($name, $email, $password): void {
        $user = User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'platform_role' => 'super_admin', 'status' => 'active', 'email_verified_at' => now(), 'activated_at' => now(), 'password_changed_at' => now(), 'preferred_locale' => 'en', 'preferred_theme' => 'system']);
        DB::table('audit_logs')->insert(['id' => (string) str()->uuid(), 'actor_id' => $user->id, 'action' => 'admin.super_admin_created', 'resource_type' => 'user', 'resource_id' => $user->id, 'metadata' => json_encode(['mfa_required' => true]), 'created_at' => now(), 'updated_at' => now()]);
    });
    $this->info('Platform Super Admin created. Complete MFA enrollment before production use.');
})->purpose('Create the initial LUXORA Platform Super Admin without printing credentials');

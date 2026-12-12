<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Support\PasswordPolicy;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redis;
use Database\Seeders\DemoDataSeeder;

Artisan::command('luxora:status', function (): void {
    $this->info('LUXORA application console is available.');
})->purpose('Report LUXORA console availability');

Artisan::command('luxora:env-check', function (): int {
    $criticalFailure = false;
    $this->line('LUXORA environment check');
    $key = (string) config('app.key');
    $this->line('APP_KEY: '.($key !== '' ? 'PASS (value hidden)' : 'FAIL (missing)'));
    if ($key === '') $criticalFailure = true;

    foreach (['database' => fn () => DB::connection()->getPdo(), 'redis' => fn () => Redis::connection()->ping()] as $name => $probe) {
        try {
            $probe();
            $this->line(strtoupper($name).': PASS');
        } catch (Throwable $exception) {
            $this->line(strtoupper($name).': BLOCKED ('.$exception::class.')');
            $criticalFailure = true;
        }
    }

    $this->line('Session driver: '.(string) config('session.driver'));
    $this->line('Cache store: '.(string) config('cache.default'));
    $this->line('Queue connection: '.(string) config('queue.default'));
    $this->line('Sanctum stateful domains: '.implode(',', (array) config('sanctum.stateful')));
    $this->line('CORS credentials: '.(config('cors.supports_credentials') ? 'enabled' : 'disabled'));
    $this->line('Admin URL: '.(string) config('app.admin_url', env('ADMIN_URL', 'not configured')));
    return $criticalFailure ? 1 : 0;
})->purpose('Check environment, encryption, database, Redis and authentication configuration without exposing secrets');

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

Artisan::command('luxora:seed-demo {--force-local : Confirm that this is an explicitly authorized local/test seed}', function (): int {
    if (! in_array(app()->environment(), ['local', 'testing'], true) || ! $this->option('force-local')) {
        $this->error('Demo data seeding is restricted to an explicitly authorized local/testing environment. Use --force-local.');
        return 1;
    }
    $this->call('db:seed', ['--class' => DemoDataSeeder::class, '--force' => true]);
    return 0;
})->purpose('Seed idempotent synthetic LUXORA catalog and inventory for local/testing only');

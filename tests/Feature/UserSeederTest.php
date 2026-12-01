<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('requires configured bootstrap administrator credentials', function () {
    config([
        'admin.bootstrap_admin.email' => null,
        'admin.bootstrap_admin.password' => null,
    ]);

    expect(fn () => app(UserSeeder::class)->run())
        ->toThrow(InvalidArgumentException::class);

    expect(User::query()->count())->toBe(0);
});

it('seeds the configured administrator idempotently', function () {
    $email = 'bootstrap-admin@example.test';
    $password = 'local-test-password-at-least-12';

    config([
        'admin.bootstrap_admin.username' => 'bootstrap-admin',
        'admin.bootstrap_admin.email' => $email,
        'admin.bootstrap_admin.password' => $password,
    ]);

    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(UserSeeder::class);

    $administrator = User::query()->where('email', $email)->firstOrFail();

    expect(User::query()->where('email', $email)->count())->toBe(1)
        ->and(DB::table('role_user')->where('user_id', $administrator->id)->count())->toBe(1)
        ->and(Role::query()->where('role_name', 'superadmin')->exists())->toBeTrue()
        ->and(Hash::check($password, $administrator->password))->toBeTrue();
});

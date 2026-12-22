<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::create([
        'role_name' => 'superadmin',
        'display_name' => 'Super Admin',
        'guard_name' => 'admin',
        'is_system' => true,
        'is_active' => true,
    ]);

    $perm = Permission::create([
        'permission_name' => 'temple_web_announcements.read',
        'display_name' => 'Announcements read',
        'guard_name' => 'admin',
        'resource' => 'temple_web_announcements',
        'module' => 'temple_web_announcements',
        'action' => 'read',
        'is_active' => true,
    ]);
    $this->superadminRole->permissions()->attach($perm->id, ['is_active' => true]);

    $this->admin = User::factory()->create([
        'username' => 'timeout_admin',
        'email' => 'timeout.admin@example.test',
        'password' => 'SecretPass123!',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
});

test('session inactivity timeout redirects to login with redirect query param and returns after login', function () {
    $targetPath = parse_url(route('admin.temple-web-announcements.index', ['page' => 2]), PHP_URL_PATH)
        .'?'.parse_url(route('admin.temple-web-announcements.index', ['page' => 2]), PHP_URL_QUERY);

    $response = $this->actingAs($this->admin, 'admin')
        ->withSession(['admin_last_activity_time' => time() - ((int) config('admin.session_timeout', 900) + 60)])
        ->get($targetPath);

    $expectedLoginUrl = route('admin.auth.login', [
        'redirect' => $targetPath,
        'reason' => 'timeout',
    ]);

    $response->assertRedirect($expectedLoginUrl);

    $this->get($expectedLoginUrl)->assertOk();

    $this->post(route('admin.auth.login.post'), [
        'email' => $this->admin->email,
        'password' => 'SecretPass123!',
        'redirect' => $targetPath,
    ])->assertRedirect($targetPath);
});

test('safe redirect resolver blocks external and protocol-relative open redirects', function () {
    $request = Request::create('https://nms.local/admin/login', 'GET');

    expect(SafeRedirectResolver::sanitizeRedirectTarget($request, 'https://evil.com/phish'))->toBeNull()
        ->and(SafeRedirectResolver::sanitizeRedirectTarget($request, '//evil.com/phish'))->toBeNull()
        ->and(SafeRedirectResolver::sanitizeRedirectTarget($request, '/cp-admin/auth/login'))->toBeNull()
        ->and(SafeRedirectResolver::sanitizeRedirectTarget($request, '/cp-admin/temple-events?page=3'))->toBe('/cp-admin/temple-events?page=3')
        ->and(SafeRedirectResolver::sanitizeRedirectTarget($request, 'https://nms.local/cp-admin/pages'))->toBe('/cp-admin/pages');
});

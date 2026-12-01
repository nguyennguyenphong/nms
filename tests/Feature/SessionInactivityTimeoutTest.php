<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Ensure roles exist
    Role::firstOrCreate(['role_name' => 'admin', 'id' => 'admin', 'is_active' => true]);
    Role::firstOrCreate(['role_name' => 'superadmin', 'id' => 'superadmin', 'is_active' => true]);
    Role::firstOrCreate(['role_name' => 'buddhist', 'id' => 'buddhist', 'is_active' => true]);
    Role::firstOrCreate(['role_name' => 'client', 'id' => 'client', 'is_active' => true]);
});

test('admin user with recent activity can access protected admin dashboard', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('role_name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin, 'admin')
        ->withSession(['admin_last_activity_time' => time()])
        ->get(route('admin.dashboard.index'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dashboard/index')
            ->has('dashboard')
            ->has('recentNews')
            ->has('recentActivities')
        );
});

test('admin user is automatically logged out and redirected to login when inactive past timeout', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('role_name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    // Timeout is 900 seconds; set last activity to 1000 seconds ago
    $response = $this->actingAs($admin, 'admin')
        ->withSession(['admin_last_activity_time' => time() - 1000])
        ->get(route('admin.dashboard.index'));

    $response->assertRedirect(route('admin.auth.login'));
    $response->assertSessionHas('toast', function ($toast) {
        return $toast['type'] === 'warning'
            && str_contains($toast['message'], 'hết hạn do không có thao tác');
    });

    // Ensure user was logged out
    $this->assertFalse(auth()->guard('admin')->check());
});

test('ajax request for timed out admin returns 401 with redirect url in json', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('role_name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin, 'admin')
        ->withSession(['admin_last_activity_time' => time() - 1000])
        ->getJson(route('admin.dashboard.index'));

    $response->assertStatus(401);
    $response->assertJson([
        'redirect' => route('admin.auth.login'),
    ]);

    $this->assertFalse(auth()->guard('admin')->check());
});

test('buddhist user is exempt from inactivity timeout and remains logged in', function () {
    $buddhistUser = User::factory()->create();
    $buddhistRole = Role::where('role_name', 'buddhist')->first();
    $buddhistUser->roles()->attach($buddhistRole->id);

    // Set last activity to 2000 seconds ago (far past timeout)
    $response = $this->actingAs($buddhistUser, 'web')
        ->withSession(['admin_last_activity_time' => time() - 2000])
        ->get(route('home.index'));

    $response->assertStatus(200);
    // User must still be authenticated
    $this->assertTrue(auth()->guard('web')->check());
});

test('client user is exempt from inactivity timeout and remains logged in', function () {
    $clientUser = User::factory()->create();
    $clientRole = Role::where('role_name', 'client')->first();
    $clientUser->roles()->attach($clientRole->id);

    $response = $this->actingAs($clientUser, 'web')
        ->withSession(['admin_last_activity_time' => time() - 2000])
        ->get(route('home.index'));

    $response->assertStatus(200);
    $this->assertTrue(auth()->guard('web')->check());
});

test('ping endpoint refreshes activity timestamp for authenticated admin', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('role_name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    $response = $this->actingAs($admin, 'admin')
        ->getJson(route('admin.ping'));

    $response->assertStatus(200);
    $response->assertJsonStructure(['status', 'timestamp']);
});

test('login page displays timeout toast when accessed with timeout param', function () {
    $response = $this->get(route('admin.auth.login', ['timeout' => 1]));

    $response->assertStatus(200);
    $response->assertSessionHas('toast', function ($toast) {
        return $toast['type'] === 'warning'
            && str_contains($toast['message'], 'hết hạn');
    });
});

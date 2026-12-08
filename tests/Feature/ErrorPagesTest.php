<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    Route::get('/_test/error-401', fn () => abort(401));
    Route::get('/_test/error-403', fn () => abort(403));
    Route::get('/_test/error-429', function () {
        throw new ThrottleRequestsException('Too Many Attempts.', null, ['Retry-After' => 45]);
    });
    Route::get('/_test/error-500', function () {
        throw new RuntimeException('Simulated internal error');
    });
    Route::get('/admin/_test/error-403', fn () => abort(403));
});

test('401 error renders unauthorized inertia page with login and home urls', function () {
    $this->get('/_test/error-401')
        ->assertStatus(401)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/unauthorized')
            ->where('status', 401)
            ->where('homeUrl', route('home.index'))
            ->where('loginUrl', route('login'))
            ->where('isAdmin', false)
        );
});

test('403 error renders forbidden inertia page with context-aware dashboard url for admin', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $this->actingAs($admin, 'admin');

    $this->get('/admin/_test/error-403')
        ->assertStatus(403)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/forbidden')
            ->where('status', 403)
            ->where('isAdmin', true)
            ->where('isAuthenticated', true)
            ->where('dashboardUrl', route('admin.dashboard.index'))
        );
});

test('404 error renders not-found inertia page with translations hydrated', function () {
    $this->get('/non-existent-enterprise-route-404')
        ->assertStatus(404)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/not-found')
            ->where('status', 404)
            ->has('translations.admin.errors.404.title')
        );
});

test('405 error renders method-not-allowed inertia page with allowed methods', function () {
    $this->post('/_test/error-401')
        ->assertStatus(405)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/method-not-allowed')
            ->where('status', 405)
            ->has('allowedMethods')
        );
});

test('429 error renders too-many-requests inertia page with retryAfter', function () {
    $this->get('/_test/error-429')
        ->assertStatus(429)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/too-many-requests')
            ->where('status', 429)
            ->where('retryAfter', 45)
        );
});

test('429 error renders too-many-requests immediately for X-Inertia requests', function () {
    $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->get('/_test/error-429')
        ->assertStatus(429)
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'errors/too-many-requests')
        ->assertJsonPath('props.status', 429)
        ->assertJsonPath('props.retryAfter', 45);
});

test('500 error renders server-error inertia page with requestId and json fallback', function () {
    $this->get('/_test/error-500')
        ->assertStatus(500)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/server-error')
            ->where('status', 500)
            ->whereType('requestId', 'string')
        );

    $this->getJson('/_test/error-500')
        ->assertStatus(500)
        ->assertJsonStructure(['message', 'status', 'request_id'])
        ->assertJsonPath('status', 500);
});

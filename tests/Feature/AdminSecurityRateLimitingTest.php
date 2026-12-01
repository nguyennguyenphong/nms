<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

test('admin login endpoint is throttled after repeated attempts', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('admin.auth.login.post'), [
            'username' => 'admin_test',
            'password' => 'wrong_password',
        ]);
    }

    $response = $this->post(route('admin.auth.login.post'), [
        'username' => 'admin_test',
        'password' => 'wrong_password',
    ]);

    $response->assertStatus(429)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/too-many-requests')
            ->has('retryAfter')
        );
});

test('admin forgot password endpoint is throttled after repeated attempts', function () {
    for ($i = 0; $i < 3; $i++) {
        $this->post(route('admin.auth.forgotPassword.post'), [
            'email' => 'admin@chualongkhanh.vn',
        ]);
    }

    $response = $this->post(route('admin.auth.forgotPassword.post'), [
        'email' => 'admin@chualongkhanh.vn',
    ]);

    $response->assertStatus(429)
        ->assertInertia(fn (Assert $page) => $page
            ->component('errors/too-many-requests')
            ->has('retryAfter')
        );
});

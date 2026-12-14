<?php

use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use App\Modules\Common\Presentation\Http\Rules\Cloudflare\ValidTurnstile;
use App\Modules\User\Presentation\Http\Requests\LoginRequest as UserLoginRequest;
use App\Modules\User\Presentation\Http\Requests\User\RegisterRequest as UserRegisterRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

uses(RefreshDatabase::class);

test('turnstile service bypasses verification when disabled', function () {
    config()->set('services.cloudflare.turnstile.enabled', false);

    $service = app(TurnstileService::class);

    expect($service->isEnabled())->toBeFalse();
    expect($service->verify(''))->toBeTrue();

    $validator = Validator::make(
        ['cf_turnstile_response' => ''],
        ['cf_turnstile_response' => [new ValidTurnstile]]
    );

    expect($validator->fails())->toBeFalse();
});

test('turnstile service verifies token against cloudflare when enabled', function () {
    config()->set('services.cloudflare.turnstile.enabled', true);
    config()->set('services.cloudflare.turnstile.site_key', 'test-site-key');
    config()->set('services.cloudflare.turnstile.secret_key', 'test-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => true,
        ], 200),
    ]);

    $service = app(TurnstileService::class);

    expect($service->isEnabled())->toBeTrue();
    expect($service->siteKey())->toBe('test-site-key');
    expect($service->verify('valid-token', '127.0.0.1'))->toBeTrue();

    Http::assertSentCount(1);
});

test('valid turnstile rule rejects missing or invalid token when enabled', function () {
    config()->set('services.cloudflare.turnstile.enabled', true);
    config()->set('services.cloudflare.turnstile.secret_key', 'test-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => false,
        ], 200),
    ]);

    $missingValidator = Validator::make(
        ['cf_turnstile_response' => ''],
        ['cf_turnstile_response' => ['required', 'string', new ValidTurnstile]]
    );
    expect($missingValidator->fails())->toBeTrue();

    $invalidValidator = Validator::make(
        ['cf_turnstile_response' => 'bad-token'],
        ['cf_turnstile_response' => [new ValidTurnstile]]
    );
    expect($invalidValidator->fails())->toBeTrue();
});

test('admin login request requires valid turnstile token when enabled', function () {
    config()->set('services.cloudflare.turnstile.enabled', true);
    config()->set('services.cloudflare.turnstile.secret_key', 'test-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => false,
        ], 200),
    ]);

    $response = $this->post(route('admin.auth.login.post'), [
        'email' => 'admin@example.com',
        'password' => 'secret123',
        'cf-turnstile-response' => 'invalid-token',
    ]);

    $response->assertSessionHasErrors(['cf_turnstile_response']);
});

test('user login and register requests enforce turnstile rules when enabled', function () {
    config()->set('services.cloudflare.turnstile.enabled', true);
    config()->set('services.cloudflare.turnstile.secret_key', 'test-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => false,
        ], 200),
    ]);

    $loginRequest = new UserLoginRequest;
    $loginValidator = Validator::make([
        'email' => 'user@example.com',
        'password' => 'password123',
        'cf_turnstile_response' => 'invalid-token',
    ], $loginRequest->rules());

    expect($loginValidator->fails())->toBeTrue();
    expect($loginValidator->errors()->has('cf_turnstile_response'))->toBeTrue();

    $registerRequest = new UserRegisterRequest;
    $registerValidator = Validator::make([
        'username' => 'Phật Tử A',
        'email' => 'newuser@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
        'cf_turnstile_response' => '',
    ], $registerRequest->rules());

    expect($registerValidator->fails())->toBeTrue();
    expect($registerValidator->errors()->has('cf_turnstile_response'))->toBeTrue();
});

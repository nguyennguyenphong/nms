<?php

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UpdateUserUseCase
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UserEntity
    {
        $existing = $this->service->findByCode($code);

        $entity = UserEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            username: array_key_exists('username', $data) ? $data['username'] : $existing->getUsername(),
            email: array_key_exists('email', $data) ? $data['email'] : $existing->getEmail(),
            password: (array_key_exists('password', $data) && ! empty($data['password'])) ? $data['password'] : $existing->getPassword(),
            phone: array_key_exists('phone', $data) ? $data['phone'] : $existing->getPhone(),
            is_active: array_key_exists('is_active', $data) ? $data['is_active'] : $existing->getUserStatus(),
            user_avatar: array_key_exists('user_avatar', $data) ? $data['user_avatar'] : $existing->getUserAvatar(),
            last_login_at: array_key_exists('last_login_at', $data) ? (! empty($data['last_login_at']) ? Carbon::parse($data['last_login_at']) : null) : $existing->getLastLoginAt(),
            last_login_ip: array_key_exists('last_login_ip', $data) ? $data['last_login_ip'] : $existing->getLastLoginIp(),
            login_attempts: array_key_exists('login_attempts', $data) ? $data['login_attempts'] : $existing->getLoginAttempts(),
            locked_until: array_key_exists('locked_until', $data) ? (! empty($data['locked_until']) ? Carbon::parse($data['locked_until']) : null) : $existing->getLockedUntil(),
            email_verified_at: array_key_exists('email_verified_at', $data) ? (! empty($data['email_verified_at']) ? Carbon::parse($data['email_verified_at']) : null) : $existing->getEmailVerifiedAt(),
            phone_verified_at: array_key_exists('phone_verified_at', $data) ? (! empty($data['phone_verified_at']) ? Carbon::parse($data['phone_verified_at']) : null) : $existing->getPhoneVerifiedAt(),
            two_factor_enabled: array_key_exists('two_factor_enabled', $data) ? $data['two_factor_enabled'] : $existing->getTwoFactorEnabled(),
            two_factor_secret: array_key_exists('two_factor_secret', $data) ? $data['two_factor_secret'] : $existing->getTwoFactorSecret(),
            remember_token: array_key_exists('remember_token', $data) ? $data['remember_token'] : $existing->getRememberToken(),
            image_qr: array_key_exists('image_qr', $data) ? $data['image_qr'] : $existing->getImageQr(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}

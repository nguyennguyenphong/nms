<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Carbon\Carbon;

class UpdateUserUseCase extends BaseUseCase
{
    public function __construct(
        protected UserService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $existing = $this->service->findById($id);
        $hasNewPassword = array_key_exists('password', $data) && ! empty($data['password']);

        $userAvatar = $existing->getUserAvatar();
        if (! empty($data['remove_user_avatar'])) {
            $userAvatar = null;
        } elseif (array_key_exists('user_avatar', $data) && is_string($data['user_avatar']) && $data['user_avatar'] !== '') {
            $userAvatar = $data['user_avatar'];
        }

        $imageQr = $existing->getImageQr();
        if (! empty($data['remove_image_qr'])) {
            $imageQr = null;
        } elseif (array_key_exists('image_qr', $data) && is_string($data['image_qr']) && $data['image_qr'] !== '') {
            $imageQr = $data['image_qr'];
        }

        $lockedUntil = array_key_exists('locked_until', $data)
            ? (! empty($data['locked_until']) ? Carbon::parse($data['locked_until']) : null)
            : $existing->getLockedUntil();

        $loginAttempts = array_key_exists('login_attempts', $data)
            ? ($data['login_attempts'] !== null ? (int) $data['login_attempts'] : null)
            : $existing->getLoginAttempts();

        if (array_key_exists('locked_until', $data) && $lockedUntil === null) {
            $loginAttempts = 0;
        }

        $twoFactorEnabled = array_key_exists('two_factor_enabled', $data)
            ? ($data['two_factor_enabled'] !== null ? (bool) $data['two_factor_enabled'] : $existing->getTwoFactorEnabled())
            : $existing->getTwoFactorEnabled();

        $twoFactorSecret = $twoFactorEnabled
            ? ($existing->getTwoFactorSecret() ?: \Illuminate\Support\Str::random(32))
            : null;

        $entity = UserEntity::update(
            id: $existing->getId(),
            username: array_key_exists('username', $data) ? ($data['username'] !== null ? trim((string) $data['username']) : null) : $existing->getUsername(),
            email: array_key_exists('email', $data) ? ($data['email'] !== null ? mb_strtolower(trim((string) $data['email'])) : null) : $existing->getEmail(),
            password: $hasNewPassword ? (string) $data['password'] : $existing->getPassword(),
            phone: array_key_exists('phone', $data) ? ($data['phone'] !== null ? trim((string) $data['phone']) : null) : $existing->getPhone(),
            isActive: array_key_exists('is_active', $data) ? ($data['is_active'] !== null ? (bool) $data['is_active'] : null) : $existing->getUserStatus(),
            userAvatar: $userAvatar,
            lastLoginAt: array_key_exists('last_login_at', $data) ? (! empty($data['last_login_at']) ? Carbon::parse($data['last_login_at']) : null) : $existing->getLastLoginAt(),
            lastLoginIp: array_key_exists('last_login_ip', $data) ? ($data['last_login_ip'] !== null ? (string) $data['last_login_ip'] : null) : $existing->getLastLoginIp(),
            loginAttempts: $loginAttempts,
            lockedUntil: $lockedUntil,
            emailVerifiedAt: array_key_exists('email_verified_at', $data) ? (! empty($data['email_verified_at']) ? Carbon::parse($data['email_verified_at']) : null) : $existing->getEmailVerifiedAt(),
            phoneVerifiedAt: array_key_exists('phone_verified_at', $data) ? (! empty($data['phone_verified_at']) ? Carbon::parse($data['phone_verified_at']) : null) : $existing->getPhoneVerifiedAt(),
            twoFactorEnabled: $twoFactorEnabled,
            twoFactorSecret: $twoFactorSecret,
            rememberToken: array_key_exists('remember_token', $data) ? ($data['remember_token'] !== null ? (string) $data['remember_token'] : null) : $existing->getRememberToken(),
            imageQr: $imageQr,
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->updateWithDirtyCheck($existing, $entity, $hasNewPassword);
    }
}

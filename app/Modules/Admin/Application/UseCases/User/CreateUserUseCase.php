<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateUserUseCase extends BaseUseCase
{
    public function __construct(
        protected UserService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): UserEntity
    {
        $authId = $this->resolveAuthId();

        $twoFactorEnabled = isset($data['two_factor_enabled']) && (bool) $data['two_factor_enabled'];
        $twoFactorSecret = $twoFactorEnabled
            ? (isset($data['two_factor_secret']) && $data['two_factor_secret'] !== '' ? (string) $data['two_factor_secret'] : Str::random(32))
            : null;

        $entity = UserEntity::create(
            username: isset($data['username']) ? trim((string) $data['username']) : null,
            email: isset($data['email']) ? mb_strtolower(trim((string) $data['email'])) : null,
            password: isset($data['password']) ? (string) $data['password'] : null,
            phone: isset($data['phone']) ? trim((string) $data['phone']) : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            userAvatar: isset($data['user_avatar']) ? (string) $data['user_avatar'] : null,
            lastLoginAt: isset($data['last_login_at']) && ! empty($data['last_login_at']) ? Carbon::parse($data['last_login_at']) : null,
            lastLoginIp: isset($data['last_login_ip']) ? (string) $data['last_login_ip'] : null,
            loginAttempts: isset($data['login_attempts']) ? (int) $data['login_attempts'] : null,
            lockedUntil: isset($data['locked_until']) && ! empty($data['locked_until']) ? Carbon::parse($data['locked_until']) : null,
            emailVerifiedAt: isset($data['email_verified_at']) && ! empty($data['email_verified_at']) ? Carbon::parse($data['email_verified_at']) : null,
            phoneVerifiedAt: isset($data['phone_verified_at']) && ! empty($data['phone_verified_at']) ? Carbon::parse($data['phone_verified_at']) : null,
            twoFactorEnabled: $twoFactorEnabled,
            twoFactorSecret: $twoFactorSecret,
            rememberToken: isset($data['remember_token']) ? (string) $data['remember_token'] : null,
            imageQr: isset($data['image_qr']) ? (string) $data['image_qr'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}

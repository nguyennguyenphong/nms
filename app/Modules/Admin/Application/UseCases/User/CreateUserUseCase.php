<?php

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateUserUseCase
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): UserEntity
    {
        $entity = UserEntity::create(
            code: (string) Str::uuid7(),
            username: isset($data['username']) ? $data['username'] : null,
            email: isset($data['email']) ? $data['email'] : null,
            password: isset($data['password']) ? $data['password'] : null,
            phone: isset($data['phone']) ? $data['phone'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            user_avatar: isset($data['user_avatar']) ? $data['user_avatar'] : null,
            last_login_at: isset($data['last_login_at']) && ! empty($data['last_login_at']) ? Carbon::parse($data['last_login_at']) : null,
            last_login_ip: isset($data['last_login_ip']) ? $data['last_login_ip'] : null,
            login_attempts: isset($data['login_attempts']) ? $data['login_attempts'] : null,
            locked_until: isset($data['locked_until']) && ! empty($data['locked_until']) ? Carbon::parse($data['locked_until']) : null,
            email_verified_at: isset($data['email_verified_at']) && ! empty($data['email_verified_at']) ? Carbon::parse($data['email_verified_at']) : null,
            phone_verified_at: isset($data['phone_verified_at']) && ! empty($data['phone_verified_at']) ? Carbon::parse($data['phone_verified_at']) : null,
            two_factor_enabled: isset($data['two_factor_enabled']) ? $data['two_factor_enabled'] : null,
            two_factor_secret: isset($data['two_factor_secret']) ? $data['two_factor_secret'] : null,
            remember_token: isset($data['remember_token']) ? $data['remember_token'] : null,
            image_qr: isset($data['image_qr']) ? $data['image_qr'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}

<?php

namespace App\Modules\Admin\Presentation\ViewModels\User;

class UserViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $username,
        public readonly ?string $email,
        public readonly ?string $password,
        public readonly ?string $phone,
        public readonly ?string $is_active,
        public readonly ?string $user_avatar,
        public readonly ?string $last_login_at,
        public readonly ?string $last_login_ip,
        public readonly ?int $login_attempts,
        public readonly ?string $locked_until,
        public readonly ?string $email_verified_at,
        public readonly ?string $phone_verified_at,
        public readonly ?int $two_factor_enabled,
        public readonly ?string $two_factor_secret,
        public readonly ?string $remember_token,
        public readonly ?string $image_qr,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public ?array $roles = [];

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            username: $entity->getUsername(),
            email: $entity->getEmail(),
            password: $entity->getPassword(),
            phone: $entity->getPhone(),
            is_active: $entity->getUserStatus(),
            user_avatar: $entity->getUserAvatar(),
            last_login_at: $entity->getLastLoginAt()?->toDateTimeString(),
            last_login_ip: $entity->getLastLoginIp(),
            login_attempts: $entity->getLoginAttempts(),
            locked_until: $entity->getLockedUntil()?->toDateTimeString(),
            email_verified_at: $entity->getEmailVerifiedAt()?->toDateTimeString(),
            phone_verified_at: $entity->getPhoneVerifiedAt()?->toDateTimeString(),
            two_factor_enabled: $entity->getTwoFactorEnabled(),
            two_factor_secret: $entity->getTwoFactorSecret(),
            remember_token: $entity->getRememberToken(),
            image_qr: $entity->getImageQr(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}

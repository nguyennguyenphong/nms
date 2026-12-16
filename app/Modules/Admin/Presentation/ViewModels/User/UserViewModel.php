<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\User;

use App\Modules\Admin\Domain\Entities\User as UserEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class UserViewModel extends BaseViewModel
{
    /** @var array<int, string>|null */
    public ?array $roles = [];

    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
        public readonly ?string $phone,
        public readonly bool $isActive,
        public readonly ?string $userAvatar,
        public readonly ?string $lastLoginAt,
        public readonly ?string $lastLoginIp,
        public readonly int $loginAttempts,
        public readonly ?string $lockedUntil,
        public readonly ?string $emailVerifiedAt,
        public readonly ?string $phoneVerifiedAt,
        public readonly bool $twoFactorEnabled,
        public readonly ?string $twoFactorSecret,
        public readonly ?string $rememberToken,
        public readonly ?string $imageQr,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly string $detailUrl,
        public readonly string $deleteConfirmationUrl,
        public readonly string $deleteUrl,
        public readonly string $lockUrl,
    ) {}

    public static function fromEntity(UserEntity $entity): self
    {
        $id = $entity->getId();

        return new self(
            id: $id,
            username: $entity->getUsername(),
            email: $entity->getEmail(),
            password: $entity->getPassword(),
            phone: $entity->getPhone(),
            isActive: $entity->getUserStatus(),
            userAvatar: $entity->getUserAvatar(),
            lastLoginAt: $entity->getLastLoginAt()?->toDateTimeString(),
            lastLoginIp: $entity->getLastLoginIp(),
            loginAttempts: $entity->getLoginAttempts(),
            lockedUntil: $entity->getLockedUntil()?->toDateTimeString(),
            emailVerifiedAt: $entity->getEmailVerifiedAt()?->toDateTimeString(),
            phoneVerifiedAt: $entity->getPhoneVerifiedAt()?->toDateTimeString(),
            twoFactorEnabled: $entity->getTwoFactorEnabled(),
            twoFactorSecret: $entity->getTwoFactorSecret(),
            rememberToken: $entity->getRememberToken(),
            imageQr: $entity->getImageQr(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            detailUrl: route('admin.user.show', $id),
            deleteConfirmationUrl: route('admin.user.confirmDelete', $id),
            deleteUrl: route('admin.user.delete', $id),
            lockUrl: route('admin.user.lock', $id),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_active' => $this->isActive,
            'user_avatar' => $this->userAvatar,
            'last_login_at' => self::formatNullableDatetime($this->lastLoginAt),
            'last_login_ip' => $this->lastLoginIp,
            'login_attempts' => $this->loginAttempts,
            'locked_until' => self::formatNullableDatetime($this->lockedUntil),
            'email_verified_at' => self::formatNullableDatetime($this->emailVerifiedAt),
            'phone_verified_at' => self::formatNullableDatetime($this->phoneVerifiedAt),
            'two_factor_enabled' => $this->twoFactorEnabled,
            'image_qr' => $this->imageQr,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'roles' => $this->roles ?? [],
            'detail_url' => $this->detailUrl,
            'delete_confirmation_url' => $this->deleteConfirmationUrl,
            'delete_url' => $this->deleteUrl,
            'lock_url' => $this->lockUrl,
        ];
    }
}

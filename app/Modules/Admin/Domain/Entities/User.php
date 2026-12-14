<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing an administrative user.
 */
class User extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $username;

    private string $email;

    private string $password;

    private ?string $phone;

    private ?string $userAvatar;

    private ?Carbon $lastLoginAt;

    private ?string $lastLoginIp;

    private int $loginAttempts;

    private ?Carbon $lockedUntil;

    private ?Carbon $emailVerifiedAt;

    private ?Carbon $phoneVerifiedAt;

    private bool $twoFactorEnabled;

    private ?string $twoFactorSecret;

    private ?string $rememberToken;

    private ?string $imageQr;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $username,
        string $email,
        string $password,
        ?string $phone,
        bool $isActive,
        ?string $userAvatar,
        ?Carbon $lastLoginAt,
        ?string $lastLoginIp,
        int $loginAttempts,
        ?Carbon $lockedUntil,
        ?Carbon $emailVerifiedAt,
        ?Carbon $phoneVerifiedAt,
        bool $twoFactorEnabled,
        ?string $twoFactorSecret,
        ?string $rememberToken,
        ?string $imageQr,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->isActive = $isActive;
        $this->userAvatar = $userAvatar;
        $this->lastLoginAt = $lastLoginAt;
        $this->lastLoginIp = $lastLoginIp;
        $this->loginAttempts = $loginAttempts;
        $this->lockedUntil = $lockedUntil;
        $this->emailVerifiedAt = $emailVerifiedAt;
        $this->phoneVerifiedAt = $phoneVerifiedAt;
        $this->twoFactorEnabled = $twoFactorEnabled;
        $this->twoFactorSecret = $twoFactorSecret;
        $this->rememberToken = $rememberToken;
        $this->imageQr = $imageQr;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?bool $isActive,
        ?string $userAvatar,
        ?Carbon $lastLoginAt,
        ?string $lastLoginIp,
        ?int $loginAttempts,
        ?Carbon $lockedUntil,
        ?Carbon $emailVerifiedAt,
        ?Carbon $phoneVerifiedAt,
        ?bool $twoFactorEnabled,
        ?string $twoFactorSecret,
        ?string $rememberToken,
        ?string $imageQr,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($username ?? ''),
            (string) ($email ?? ''),
            (string) ($password ?? ''),
            $phone,
            (bool) ($isActive ?? true),
            $userAvatar,
            $lastLoginAt,
            $lastLoginIp,
            (int) ($loginAttempts ?? 0),
            $lockedUntil,
            $emailVerifiedAt,
            $phoneVerifiedAt,
            (bool) ($twoFactorEnabled ?? false),
            $twoFactorSecret,
            $rememberToken,
            $imageQr,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?bool $isActive,
        ?string $userAvatar,
        ?Carbon $lastLoginAt,
        ?string $lastLoginIp,
        ?int $loginAttempts,
        ?Carbon $lockedUntil,
        ?Carbon $emailVerifiedAt,
        ?Carbon $phoneVerifiedAt,
        ?bool $twoFactorEnabled,
        ?string $twoFactorSecret,
        ?string $rememberToken,
        ?string $imageQr,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($username ?? ''),
            (string) ($email ?? ''),
            (string) ($password ?? ''),
            $phone,
            (bool) ($isActive ?? true),
            $userAvatar,
            $lastLoginAt,
            $lastLoginIp,
            (int) ($loginAttempts ?? 0),
            $lockedUntil,
            $emailVerifiedAt,
            $phoneVerifiedAt,
            (bool) ($twoFactorEnabled ?? false),
            $twoFactorSecret,
            $rememberToken,
            $imageQr,
            null,
            null,
            null,
            null,
            $updatedBy
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            username: (string) ($attributes['username'] ?? ''),
            email: (string) ($attributes['email'] ?? ''),
            password: (string) ($attributes['password'] ?? ''),
            phone: self::normalizeNullableString($attributes['phone'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            userAvatar: self::normalizeNullableString($attributes['user_avatar'] ?? null),
            lastLoginAt: self::parseNullableCarbon($attributes['last_login_at'] ?? null),
            lastLoginIp: self::normalizeNullableString($attributes['last_login_ip'] ?? null),
            loginAttempts: (int) ($attributes['login_attempts'] ?? 0),
            lockedUntil: self::parseNullableCarbon($attributes['locked_until'] ?? null),
            emailVerifiedAt: self::parseNullableCarbon($attributes['email_verified_at'] ?? null),
            phoneVerifiedAt: self::parseNullableCarbon($attributes['phone_verified_at'] ?? null),
            twoFactorEnabled: (bool) ($attributes['two_factor_enabled'] ?? false),
            twoFactorSecret: self::normalizeNullableString($attributes['two_factor_secret'] ?? null),
            rememberToken: self::normalizeNullableString($attributes['remember_token'] ?? null),
            imageQr: self::normalizeNullableString($attributes['image_qr'] ?? null),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getUserStatus(): bool
    {
        return $this->isActive;
    }

    public function getUserAvatar(): ?string
    {
        return $this->userAvatar;
    }

    public function getLastLoginAt(): ?Carbon
    {
        return $this->lastLoginAt;
    }

    public function getLastLoginIp(): ?string
    {
        return $this->lastLoginIp;
    }

    public function getLoginAttempts(): int
    {
        return $this->loginAttempts;
    }

    public function getLockedUntil(): ?Carbon
    {
        return $this->lockedUntil;
    }

    public function getEmailVerifiedAt(): ?Carbon
    {
        return $this->emailVerifiedAt;
    }

    public function getPhoneVerifiedAt(): ?Carbon
    {
        return $this->phoneVerifiedAt;
    }

    public function getTwoFactorEnabled(): bool
    {
        return $this->twoFactorEnabled;
    }

    public function getTwoFactorSecret(): ?string
    {
        return $this->twoFactorSecret;
    }

    public function getRememberToken(): ?string
    {
        return $this->rememberToken;
    }

    public function getImageQr(): ?string
    {
        return $this->imageQr;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}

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
        bool $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        bool $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->isActive = $is_active;
        $this->userAvatar = $user_avatar;
        $this->lastLoginAt = $last_login_at;
        $this->lastLoginIp = $last_login_ip;
        $this->loginAttempts = $login_attempts;
        $this->lockedUntil = $locked_until;
        $this->emailVerifiedAt = $email_verified_at;
        $this->phoneVerifiedAt = $phone_verified_at;
        $this->twoFactorEnabled = $two_factor_enabled;
        $this->twoFactorSecret = $two_factor_secret;
        $this->rememberToken = $remember_token;
        $this->imageQr = $image_qr;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?bool $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        ?int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        ?bool $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($username ?? ''),
            (string) ($email ?? ''),
            (string) ($password ?? ''),
            $phone,
            (bool) ($is_active ?? true),
            $user_avatar,
            $last_login_at,
            $last_login_ip,
            (int) ($login_attempts ?? 0),
            $locked_until,
            $email_verified_at,
            $phone_verified_at,
            (bool) ($two_factor_enabled ?? false),
            $two_factor_secret,
            $remember_token,
            $image_qr,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?bool $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        ?int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        ?bool $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($username ?? ''),
            (string) ($email ?? ''),
            (string) ($password ?? ''),
            $phone,
            (bool) ($is_active ?? true),
            $user_avatar,
            $last_login_at,
            $last_login_ip,
            (int) ($login_attempts ?? 0),
            $locked_until,
            $email_verified_at,
            $phone_verified_at,
            (bool) ($two_factor_enabled ?? false),
            $two_factor_secret,
            $remember_token,
            $image_qr,
            null,
            null,
            null,
            null,
            $updated_by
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
            is_active: (bool) ($attributes['is_active'] ?? true),
            user_avatar: self::normalizeNullableString($attributes['user_avatar'] ?? null),
            last_login_at: self::parseNullableCarbon($attributes['last_login_at'] ?? null),
            last_login_ip: self::normalizeNullableString($attributes['last_login_ip'] ?? null),
            login_attempts: (int) ($attributes['login_attempts'] ?? 0),
            locked_until: self::parseNullableCarbon($attributes['locked_until'] ?? null),
            email_verified_at: self::parseNullableCarbon($attributes['email_verified_at'] ?? null),
            phone_verified_at: self::parseNullableCarbon($attributes['phone_verified_at'] ?? null),
            two_factor_enabled: (bool) ($attributes['two_factor_enabled'] ?? false),
            two_factor_secret: self::normalizeNullableString($attributes['two_factor_secret'] ?? null),
            remember_token: self::normalizeNullableString($attributes['remember_token'] ?? null),
            image_qr: self::normalizeNullableString($attributes['image_qr'] ?? null),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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

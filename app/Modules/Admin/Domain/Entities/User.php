<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class User
{
    private ?int $id;

    private ?string $code;

    private ?string $username;

    private ?string $email;

    private ?string $password;

    private ?string $phone;

    private ?int $is_active;

    private ?string $user_avatar;

    private ?Carbon $last_login_at;

    private ?string $last_login_ip;

    private ?int $login_attempts;

    private ?Carbon $locked_until;

    private ?Carbon $email_verified_at;

    private ?Carbon $phone_verified_at;

    private ?int $two_factor_enabled;

    private ?string $two_factor_secret;

    private ?string $remember_token;

    private ?string $image_qr;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?int $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        ?int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        ?int $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->is_active = $is_active;
        $this->user_avatar = $user_avatar;
        $this->last_login_at = $last_login_at;
        $this->last_login_ip = $last_login_ip;
        $this->login_attempts = $login_attempts;
        $this->locked_until = $locked_until;
        $this->email_verified_at = $email_verified_at;
        $this->phone_verified_at = $phone_verified_at;
        $this->two_factor_enabled = $two_factor_enabled;
        $this->two_factor_secret = $two_factor_secret;
        $this->remember_token = $remember_token;
        $this->image_qr = $image_qr;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?int $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        ?int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        ?int $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $username,
            $email,
            $password,
            $phone,
            $is_active,
            $user_avatar,
            $last_login_at,
            $last_login_ip,
            $login_attempts,
            $locked_until,
            $email_verified_at,
            $phone_verified_at,
            $two_factor_enabled,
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
        ?int $id,
        ?string $code,
        ?string $username,
        ?string $email,
        ?string $password,
        ?string $phone,
        ?int $is_active,
        ?string $user_avatar,
        ?Carbon $last_login_at,
        ?string $last_login_ip,
        ?int $login_attempts,
        ?Carbon $locked_until,
        ?Carbon $email_verified_at,
        ?Carbon $phone_verified_at,
        ?int $two_factor_enabled,
        ?string $two_factor_secret,
        ?string $remember_token,
        ?string $image_qr,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $username,
            $email,
            $password,
            $phone,
            $is_active,
            $user_avatar,
            $last_login_at,
            $last_login_ip,
            $login_attempts,
            $locked_until,
            $email_verified_at,
            $phone_verified_at,
            $two_factor_enabled,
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getUserStatus(): ?int
    {
        return $this->is_active;
    }

    public function getUserAvatar(): ?string
    {
        return $this->user_avatar;
    }

    public function getLastLoginAt(): ?Carbon
    {
        return $this->last_login_at;
    }

    public function getLastLoginIp(): ?string
    {
        return $this->last_login_ip;
    }

    public function getLoginAttempts(): ?int
    {
        return $this->login_attempts;
    }

    public function getLockedUntil(): ?Carbon
    {
        return $this->locked_until;
    }

    public function getEmailVerifiedAt(): ?Carbon
    {
        return $this->email_verified_at;
    }

    public function getPhoneVerifiedAt(): ?Carbon
    {
        return $this->phone_verified_at;
    }

    public function getTwoFactorEnabled(): ?int
    {
        return $this->two_factor_enabled;
    }

    public function getTwoFactorSecret(): ?string
    {
        return $this->two_factor_secret;
    }

    public function getRememberToken(): ?string
    {
        return $this->remember_token;
    }

    public function getImageQr(): ?string
    {
        return $this->image_qr;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}

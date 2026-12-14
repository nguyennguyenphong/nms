<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class EmailSubscriber extends BaseEntity
{
    use HasAuditMetadata;

    private string $email;

    private ?string $name;

    private ?string $phone;

    private ?int $buddhistId;

    private ?int $userId;

    private string $subscriptionType;

    private string $frequency;

    private string $status;

    private ?string $verificationToken;

    private ?Carbon $verifiedAt;

    private ?Carbon $lastSentAt;

    private Carbon $subscribedAt;

    private ?Carbon $unsubscribedAt;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $email,
        ?string $name,
        ?string $phone,
        ?int $buddhist_id,
        ?int $user_id,
        string $subscription_type,
        string $frequency,
        string $status,
        ?string $verification_token,
        ?Carbon $verified_at,
        ?Carbon $last_sent_at,
        Carbon $subscribed_at,
        ?Carbon $unsubscribed_at,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->name = $name;
        $this->phone = $phone;
        $this->buddhistId = $buddhist_id;
        $this->userId = $user_id;
        $this->subscriptionType = $subscription_type;
        $this->frequency = $frequency;
        $this->status = $status;
        $this->verificationToken = $verification_token;
        $this->verifiedAt = $verified_at;
        $this->lastSentAt = $last_sent_at;
        $this->subscribedAt = $subscribed_at;
        $this->unsubscribedAt = $unsubscribed_at;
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
        ?string $email,
        ?string $name,
        ?string $phone,
        ?int $buddhist_id,
        ?int $user_id,
        ?string $subscription_type,
        ?string $frequency,
        ?string $status,
        ?string $verification_token,
        ?Carbon $verified_at,
        ?Carbon $last_sent_at,
        ?Carbon $subscribed_at,
        ?Carbon $unsubscribed_at,
        ?int $created_by = null,
        ?int $updated_by = null
    ): self {
        return new self(
            0,
            (string) $email,
            $name,
            $phone,
            $buddhist_id,
            $user_id,
            (string) $subscription_type,
            (string) $frequency,
            (string) $status,
            $verification_token,
            $verified_at,
            $last_sent_at,
            $subscribed_at ?? Carbon::now(),
            $unsubscribed_at,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $email,
        ?string $name,
        ?string $phone,
        ?int $buddhist_id,
        ?int $user_id,
        ?string $subscription_type,
        ?string $frequency,
        ?string $status,
        ?string $verification_token,
        ?Carbon $verified_at,
        ?Carbon $last_sent_at,
        ?Carbon $subscribed_at,
        ?Carbon $unsubscribed_at,
        ?int $updated_by = null
    ): self {
        return new self(
            $id,
            (string) $email,
            $name,
            $phone,
            $buddhist_id,
            $user_id,
            (string) $subscription_type,
            (string) $frequency,
            (string) $status,
            $verification_token,
            $verified_at,
            $last_sent_at,
            $subscribed_at ?? Carbon::now(),
            $unsubscribed_at,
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
            email: (string) ($attributes['email'] ?? ''),
            name: self::normalizeNullableString($attributes['name'] ?? null),
            phone: self::normalizeNullableString($attributes['phone'] ?? null),
            buddhist_id: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            user_id: self::parseNullableInt($attributes['user_id'] ?? null),
            subscription_type: (string) ($attributes['subscription_type'] ?? ''),
            frequency: (string) ($attributes['frequency'] ?? ''),
            status: (string) ($attributes['status'] ?? ''),
            verification_token: self::normalizeNullableString($attributes['verification_token'] ?? null),
            verified_at: self::parseNullableCarbon($attributes['verified_at'] ?? null),
            last_sent_at: self::parseNullableCarbon($attributes['last_sent_at'] ?? null),
            subscribed_at: self::parseNullableCarbon($attributes['subscribed_at'] ?? null) ?? Carbon::now(),
            unsubscribed_at: self::parseNullableCarbon($attributes['unsubscribed_at'] ?? null),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhistId;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getSubscriptionType(): string
    {
        return $this->subscriptionType;
    }

    public function getFrequency(): string
    {
        return $this->frequency;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getVerificationToken(): ?string
    {
        return $this->verificationToken;
    }

    public function getVerifiedAt(): ?Carbon
    {
        return $this->verifiedAt;
    }

    public function getLastSentAt(): ?Carbon
    {
        return $this->lastSentAt;
    }

    public function getSubscribedAt(): Carbon
    {
        return $this->subscribedAt;
    }

    public function getUnsubscribedAt(): ?Carbon
    {
        return $this->unsubscribedAt;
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

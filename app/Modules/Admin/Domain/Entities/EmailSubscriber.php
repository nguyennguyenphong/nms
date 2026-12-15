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

    /**
     * @var array<int, string>
     */
    private array $subscribedTypes;

    private string $frequency;

    private string $status;

    private string $locale;

    private ?string $verificationToken;

    private ?string $unsubscribeToken;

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
        ?int $buddhistId,
        ?int $userId,
        string $subscriptionType,
        string $frequency,
        string $status,
        ?string $verificationToken,
        ?Carbon $verifiedAt,
        ?Carbon $lastSentAt,
        Carbon $subscribedAt,
        ?Carbon $unsubscribedAt,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        ?string $createdName = null,
        ?string $updatedName = null,
        array $subscribedTypes = [],
        string $locale = 'vi',
        ?string $unsubscribeToken = null
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->name = $name;
        $this->phone = $phone;
        $this->buddhistId = $buddhistId;
        $this->userId = $userId;
        $this->subscriptionType = $subscriptionType;
        $this->subscribedTypes = $subscribedTypes;
        $this->frequency = $frequency;
        $this->status = $status;
        $this->locale = $locale;
        $this->verificationToken = $verificationToken;
        $this->unsubscribeToken = $unsubscribeToken;
        $this->verifiedAt = $verifiedAt;
        $this->lastSentAt = $lastSentAt;
        $this->subscribedAt = $subscribedAt;
        $this->unsubscribedAt = $unsubscribedAt;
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
        ?string $email,
        ?string $name,
        ?string $phone,
        ?int $buddhistId,
        ?int $userId,
        ?string $subscriptionType,
        ?string $frequency,
        ?string $status,
        ?string $verificationToken,
        ?Carbon $verifiedAt,
        ?Carbon $lastSentAt,
        ?Carbon $subscribedAt,
        ?Carbon $unsubscribedAt,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        array $subscribedTypes = [],
        string $locale = 'vi',
        ?string $unsubscribeToken = null
    ): self {
        return new self(
            0,
            (string) $email,
            $name,
            $phone,
            $buddhistId,
            $userId,
            (string) $subscriptionType,
            (string) $frequency,
            (string) $status,
            $verificationToken,
            $verifiedAt,
            $lastSentAt,
            $subscribedAt ?? Carbon::now(),
            $unsubscribedAt,
            null,
            null,
            null,
            $createdBy,
            $updatedBy,
            null,
            null,
            $subscribedTypes,
            $locale,
            $unsubscribeToken
        );
    }

    public static function update(
        int $id,
        ?string $email,
        ?string $name,
        ?string $phone,
        ?int $buddhistId,
        ?int $userId,
        ?string $subscriptionType,
        ?string $frequency,
        ?string $status,
        ?string $verificationToken,
        ?Carbon $verifiedAt,
        ?Carbon $lastSentAt,
        ?Carbon $subscribedAt,
        ?Carbon $unsubscribedAt,
        ?int $updatedBy = null,
        array $subscribedTypes = [],
        string $locale = 'vi',
        ?string $unsubscribeToken = null
    ): self {
        return new self(
            $id,
            (string) $email,
            $name,
            $phone,
            $buddhistId,
            $userId,
            (string) $subscriptionType,
            (string) $frequency,
            (string) $status,
            $verificationToken,
            $verifiedAt,
            $lastSentAt,
            $subscribedAt ?? Carbon::now(),
            $unsubscribedAt,
            null,
            null,
            null,
            null,
            $updatedBy,
            null,
            null,
            $subscribedTypes,
            $locale,
            $unsubscribeToken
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
            buddhistId: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            userId: self::parseNullableInt($attributes['user_id'] ?? null),
            subscriptionType: (string) ($attributes['subscription_type'] ?? ''),
            frequency: (string) ($attributes['frequency'] ?? ''),
            status: (string) ($attributes['status'] ?? ''),
            verificationToken: self::normalizeNullableString($attributes['verification_token'] ?? null),
            verifiedAt: self::parseNullableCarbon($attributes['verified_at'] ?? null),
            lastSentAt: self::parseNullableCarbon($attributes['last_sent_at'] ?? null),
            subscribedAt: self::parseNullableCarbon($attributes['subscribed_at'] ?? null) ?? Carbon::now(),
            unsubscribedAt: self::parseNullableCarbon($attributes['unsubscribed_at'] ?? null),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
            subscribedTypes: is_array($attributes['subscribed_types'] ?? null) ? array_values($attributes['subscribed_types']) : [],
            locale: (string) ($attributes['locale'] ?? 'vi'),
            unsubscribeToken: self::normalizeNullableString($attributes['unsubscribe_token'] ?? null),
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

    /**
     * @return array<int, string>
     */
    public function getSubscribedTypes(): array
    {
        return $this->subscribedTypes;
    }

    public function getFrequency(): string
    {
        return $this->frequency;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function getVerificationToken(): ?string
    {
        return $this->verificationToken;
    }

    public function getUnsubscribeToken(): ?string
    {
        return $this->unsubscribeToken;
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

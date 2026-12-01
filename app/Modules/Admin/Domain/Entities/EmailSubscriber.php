<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class EmailSubscriber
{
    private ?int $id;

    private ?string $code;

    private ?string $email;

    private ?string $name;

    private ?string $phone;

    private ?int $buddhist_id;

    private ?int $user_id;

    private ?string $subscription_type;

    private ?string $frequency;

    private ?string $status;

    private ?string $verification_token;

    private ?Carbon $verified_at;

    private ?Carbon $last_sent_at;

    private ?Carbon $subscribed_at;

    private ?Carbon $unsubscribed_at;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->email = $email;
        $this->name = $name;
        $this->phone = $phone;
        $this->buddhist_id = $buddhist_id;
        $this->user_id = $user_id;
        $this->subscription_type = $subscription_type;
        $this->frequency = $frequency;
        $this->status = $status;
        $this->verification_token = $verification_token;
        $this->verified_at = $verified_at;
        $this->last_sent_at = $last_sent_at;
        $this->subscribed_at = $subscribed_at;
        $this->unsubscribed_at = $unsubscribed_at;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    public static function create(
        ?string $code,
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
            $code,
            $email,
            $name,
            $phone,
            $buddhist_id,
            $user_id,
            $subscription_type,
            $frequency,
            $status,
            $verification_token,
            $verified_at,
            $last_sent_at,
            $subscribed_at,
            $unsubscribed_at,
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
            $code,
            $email,
            $name,
            $phone,
            $buddhist_id,
            $user_id,
            $subscription_type,
            $frequency,
            $status,
            $verification_token,
            $verified_at,
            $last_sent_at,
            $subscribed_at,
            $unsubscribed_at,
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

    public function getEmail(): ?string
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
        return $this->buddhist_id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getSubscriptionType(): ?string
    {
        return $this->subscription_type;
    }

    public function getFrequency(): ?string
    {
        return $this->frequency;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getVerificationToken(): ?string
    {
        return $this->verification_token;
    }

    public function getVerifiedAt(): ?Carbon
    {
        return $this->verified_at;
    }

    public function getLastSentAt(): ?Carbon
    {
        return $this->last_sent_at;
    }

    public function getSubscribedAt(): ?Carbon
    {
        return $this->subscribed_at;
    }

    public function getUnsubscribedAt(): ?Carbon
    {
        return $this->unsubscribed_at;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }
}

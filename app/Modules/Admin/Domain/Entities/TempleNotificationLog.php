<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple notification delivery log.
 */
class TempleNotificationLog extends BaseEntity
{
    use HasAuditMetadata;

    private int $campaignId;

    private int $subscriberId;

    private ?string $recipientEmail;

    private ?string $recipientPhone;

    private string $channel;

    private ?string $subject;

    private ?string $content;

    private string $status;

    private ?string $errorMessage;

    private ?string $provider;

    private ?string $providerMessageId;

    private ?Carbon $sentAt;

    private ?Carbon $deliveredAt;

    private ?Carbon $openedAt;

    private ?Carbon $clickedAt;

    public function __construct(
        int $id,
        int $campaign_id,
        int $subscriber_id,
        ?string $recipient_email,
        ?string $recipient_phone,
        string $channel,
        ?string $subject,
        ?string $content,
        string $status,
        ?string $error_message,
        ?string $provider,
        ?string $provider_message_id,
        ?Carbon $sent_at,
        ?Carbon $delivered_at,
        ?Carbon $opened_at,
        ?Carbon $clicked_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->campaignId = $campaign_id;
        $this->subscriberId = $subscriber_id;
        $this->recipientEmail = $recipient_email;
        $this->recipientPhone = $recipient_phone;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->content = $content;
        $this->status = $status;
        $this->errorMessage = $error_message;
        $this->provider = $provider;
        $this->providerMessageId = $provider_message_id;
        $this->sentAt = $sent_at;
        $this->deliveredAt = $delivered_at;
        $this->openedAt = $opened_at;
        $this->clickedAt = $clicked_at;
        $this->audit = new AuditMetadata(
            createdAt: $created_at,
            updatedAt: $updated_at,
        );
    }

    public static function create(
        ?int $campaign_id,
        ?int $subscriber_id,
        ?string $recipient_email,
        ?string $recipient_phone,
        ?string $channel,
        ?string $subject,
        ?string $content,
        ?string $status,
        ?string $error_message,
        ?string $provider,
        ?string $provider_message_id,
        ?Carbon $sent_at,
        ?Carbon $delivered_at,
        ?Carbon $opened_at,
        ?Carbon $clicked_at
    ): self {
        return new self(
            0,
            (int) ($campaign_id ?? 0),
            (int) ($subscriber_id ?? 0),
            $recipient_email,
            $recipient_phone,
            (string) ($channel ?? ''),
            $subject,
            $content,
            (string) ($status ?? ''),
            $error_message,
            $provider,
            $provider_message_id,
            $sent_at,
            $delivered_at,
            $opened_at,
            $clicked_at,
            null,
            null
        );
    }

    public static function update(
        int $id,
        ?int $campaign_id,
        ?int $subscriber_id,
        ?string $recipient_email,
        ?string $recipient_phone,
        ?string $channel,
        ?string $subject,
        ?string $content,
        ?string $status,
        ?string $error_message,
        ?string $provider,
        ?string $provider_message_id,
        ?Carbon $sent_at,
        ?Carbon $delivered_at,
        ?Carbon $opened_at,
        ?Carbon $clicked_at
    ): self {
        return new self(
            $id,
            (int) ($campaign_id ?? 0),
            (int) ($subscriber_id ?? 0),
            $recipient_email,
            $recipient_phone,
            (string) ($channel ?? ''),
            $subject,
            $content,
            (string) ($status ?? ''),
            $error_message,
            $provider,
            $provider_message_id,
            $sent_at,
            $delivered_at,
            $opened_at,
            $clicked_at,
            null,
            null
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
            campaign_id: (int) ($attributes['campaign_id'] ?? 0),
            subscriber_id: (int) ($attributes['subscriber_id'] ?? 0),
            recipient_email: self::normalizeNullableString($attributes['recipient_email'] ?? null),
            recipient_phone: self::normalizeNullableString($attributes['recipient_phone'] ?? null),
            channel: (string) ($attributes['channel'] ?? ''),
            subject: self::normalizeNullableString($attributes['subject'] ?? null),
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            status: (string) ($attributes['status'] ?? ''),
            error_message: self::normalizeNullableString($attributes['error_message'] ?? null),
            provider: self::normalizeNullableString($attributes['provider'] ?? null),
            provider_message_id: self::normalizeNullableString($attributes['provider_message_id'] ?? null),
            sent_at: self::parseNullableCarbon($attributes['sent_at'] ?? null),
            delivered_at: self::parseNullableCarbon($attributes['delivered_at'] ?? null),
            opened_at: self::parseNullableCarbon($attributes['opened_at'] ?? null),
            clicked_at: self::parseNullableCarbon($attributes['clicked_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
        );
    }

    public function getCampaignId(): int
    {
        return $this->campaignId;
    }

    public function getSubscriberId(): int
    {
        return $this->subscriberId;
    }

    public function getRecipientEmail(): ?string
    {
        return $this->recipientEmail;
    }

    public function getRecipientPhone(): ?string
    {
        return $this->recipientPhone;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function getProviderMessageId(): ?string
    {
        return $this->providerMessageId;
    }

    public function getSentAt(): ?Carbon
    {
        return $this->sentAt;
    }

    public function getDeliveredAt(): ?Carbon
    {
        return $this->deliveredAt;
    }

    public function getOpenedAt(): ?Carbon
    {
        return $this->openedAt;
    }

    public function getClickedAt(): ?Carbon
    {
        return $this->clickedAt;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }
}

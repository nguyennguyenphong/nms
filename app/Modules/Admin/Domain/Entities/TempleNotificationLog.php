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

    private ?string $campaignTitle;

    public function __construct(
        int $id,
        int $campaignId,
        int $subscriberId,
        ?string $recipientEmail,
        ?string $recipientPhone,
        string $channel,
        ?string $subject,
        ?string $content,
        string $status,
        ?string $errorMessage,
        ?string $provider,
        ?string $providerMessageId,
        ?Carbon $sentAt,
        ?Carbon $deliveredAt,
        ?Carbon $openedAt,
        ?Carbon $clickedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?string $campaignTitle = null,
    ) {
        $this->id = $id;
        $this->campaignId = $campaignId;
        $this->subscriberId = $subscriberId;
        $this->recipientEmail = $recipientEmail;
        $this->recipientPhone = $recipientPhone;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->content = $content;
        $this->status = $status;
        $this->errorMessage = $errorMessage;
        $this->provider = $provider;
        $this->providerMessageId = $providerMessageId;
        $this->sentAt = $sentAt;
        $this->deliveredAt = $deliveredAt;
        $this->openedAt = $openedAt;
        $this->clickedAt = $clickedAt;
        $this->campaignTitle = $campaignTitle;
        $this->audit = new AuditMetadata(
            createdAt: $createdAt,
            updatedAt: $updatedAt,
        );
    }

    public static function create(
        ?int $campaignId,
        ?int $subscriberId,
        ?string $recipientEmail,
        ?string $recipientPhone,
        ?string $channel,
        ?string $subject,
        ?string $content,
        ?string $status,
        ?string $errorMessage,
        ?string $provider,
        ?string $providerMessageId,
        ?Carbon $sentAt,
        ?Carbon $deliveredAt,
        ?Carbon $openedAt,
        ?Carbon $clickedAt
    ): self {
        return new self(
            0,
            (int) ($campaignId ?? 0),
            (int) ($subscriberId ?? 0),
            $recipientEmail,
            $recipientPhone,
            (string) ($channel ?? ''),
            $subject,
            $content,
            (string) ($status ?? ''),
            $errorMessage,
            $provider,
            $providerMessageId,
            $sentAt,
            $deliveredAt,
            $openedAt,
            $clickedAt,
            null,
            null
        );
    }

    public static function update(
        int $id,
        ?int $campaignId,
        ?int $subscriberId,
        ?string $recipientEmail,
        ?string $recipientPhone,
        ?string $channel,
        ?string $subject,
        ?string $content,
        ?string $status,
        ?string $errorMessage,
        ?string $provider,
        ?string $providerMessageId,
        ?Carbon $sentAt,
        ?Carbon $deliveredAt,
        ?Carbon $openedAt,
        ?Carbon $clickedAt
    ): self {
        return new self(
            $id,
            (int) ($campaignId ?? 0),
            (int) ($subscriberId ?? 0),
            $recipientEmail,
            $recipientPhone,
            (string) ($channel ?? ''),
            $subject,
            $content,
            (string) ($status ?? ''),
            $errorMessage,
            $provider,
            $providerMessageId,
            $sentAt,
            $deliveredAt,
            $openedAt,
            $clickedAt,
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
            campaignId: (int) ($attributes['campaign_id'] ?? 0),
            subscriberId: (int) ($attributes['subscriber_id'] ?? 0),
            recipientEmail: self::normalizeNullableString($attributes['recipient_email'] ?? null),
            recipientPhone: self::normalizeNullableString($attributes['recipient_phone'] ?? null),
            channel: (string) ($attributes['channel'] ?? ''),
            subject: self::normalizeNullableString($attributes['subject'] ?? null),
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            status: (string) ($attributes['status'] ?? ''),
            errorMessage: self::normalizeNullableString($attributes['error_message'] ?? null),
            provider: self::normalizeNullableString($attributes['provider'] ?? null),
            providerMessageId: self::normalizeNullableString($attributes['provider_message_id'] ?? null),
            sentAt: self::parseNullableCarbon($attributes['sent_at'] ?? null),
            deliveredAt: self::parseNullableCarbon($attributes['delivered_at'] ?? null),
            openedAt: self::parseNullableCarbon($attributes['opened_at'] ?? null),
            clickedAt: self::parseNullableCarbon($attributes['clicked_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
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

    public function getCampaignTitle(): ?string
    {
        return $this->campaignTitle;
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

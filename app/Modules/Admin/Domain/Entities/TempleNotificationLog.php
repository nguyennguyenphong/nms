<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleNotificationLog
{
    private ?int $id;

    private ?string $code;

    private ?int $campaign_id;

    private ?int $subscriber_id;

    private ?string $recipient_email;

    private ?string $recipient_phone;

    private ?string $channel;

    private ?string $subject;

    private ?string $content;

    private ?string $status;

    private ?string $error_message;

    private ?string $provider;

    private ?string $provider_message_id;

    private ?Carbon $sent_at;

    private ?Carbon $delivered_at;

    private ?Carbon $opened_at;

    private ?Carbon $clicked_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?Carbon $clicked_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->campaign_id = $campaign_id;
        $this->subscriber_id = $subscriber_id;
        $this->recipient_email = $recipient_email;
        $this->recipient_phone = $recipient_phone;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->content = $content;
        $this->status = $status;
        $this->error_message = $error_message;
        $this->provider = $provider;
        $this->provider_message_id = $provider_message_id;
        $this->sent_at = $sent_at;
        $this->delivered_at = $delivered_at;
        $this->opened_at = $opened_at;
        $this->clicked_at = $clicked_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function create(
        ?string $code,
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
            $code,
            $campaign_id,
            $subscriber_id,
            $recipient_email,
            $recipient_phone,
            $channel,
            $subject,
            $content,
            $status,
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
        ?int $id,
        ?string $code,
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
            $code,
            $campaign_id,
            $subscriber_id,
            $recipient_email,
            $recipient_phone,
            $channel,
            $subject,
            $content,
            $status,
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getCampaignId(): ?int
    {
        return $this->campaign_id;
    }

    public function getSubscriberId(): ?int
    {
        return $this->subscriber_id;
    }

    public function getRecipientEmail(): ?string
    {
        return $this->recipient_email;
    }

    public function getRecipientPhone(): ?string
    {
        return $this->recipient_phone;
    }

    public function getChannel(): ?string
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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getErrorMessage(): ?string
    {
        return $this->error_message;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function getProviderMessageId(): ?string
    {
        return $this->provider_message_id;
    }

    public function getSentAt(): ?Carbon
    {
        return $this->sent_at;
    }

    public function getDeliveredAt(): ?Carbon
    {
        return $this->delivered_at;
    }

    public function getOpenedAt(): ?Carbon
    {
        return $this->opened_at;
    }

    public function getClickedAt(): ?Carbon
    {
        return $this->clicked_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }
}

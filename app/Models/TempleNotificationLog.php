<?php

namespace App\Models;

use Database\Factories\TempleNotificationLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class TempleNotificationLog
 *
 * @property int $id
 * @property int|null $campaign_id
 * @property int|null $subscriber_id
 * @property string|null $recipient_email
 * @property string|null $recipient_phone
 * @property string $channel
 * @property string $status
 * @property string $subject
 * @property string $content
 * @property string|null $error_message
 * @property string|null $provider
 * @property string|null $provider_message_id
 * @property Carbon|null $sent_at
 * @property Carbon|null $delivered_at
 * @property Carbon|null $opened_at
 * @property Carbon|null $clicked_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read TempleNotificationCampaign|null $campaign
 * @property-read EmailSubscriber|null $subscriber
 */
class TempleNotificationLog extends Model
{
    /** @use HasFactory<TempleNotificationLogFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_notification_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'campaign_id',
        'subscriber_id',
        'recipient_email',
        'recipient_phone',
        'channel',
        'status',
        'subject',
        'content',
        'error_message',
        'provider',
        'provider_message_id',
        'sent_at',
        'delivered_at',
        'opened_at',
        'clicked_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'campaign_id' => 'integer',
            'subscriber_id' => 'integer',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'opened_at' => 'datetime',
            'clicked_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the marketing campaign that dispatched this individual log.
     * Safe fallback guaranteed via onDelete('set null') structural database engine rules.
     *
     * @return BelongsTo<TempleNotificationCampaign, TempleNotificationLog>
     */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(TempleNotificationCampaign::class, 'campaign_id', 'id');
    }

    /**
     * Get the subscriber targeted by this message instance.
     * Safe fallback guaranteed via onDelete('set null') structural database engine rules.
     *
     * @return BelongsTo<EmailSubscriber, TempleNotificationLog>
     */
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(EmailSubscriber::class, 'subscriber_id', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Gateway Ingestion)
     |=======================================================*/

    /**
     * Scope a query to locate a distinct log line via Webhook callback context identifiers.
     * Aligns perfectly with 'idx_temple_logs_webhook_callback' composite index.
     *
     * @param  string  $provider  Gateway name (e.g., 'aws_ses', 'twilio', 'fcm')
     * @param  string  $messageId  Extracted reference identifier from header payload
     */
    public function scopeLookupWebhook(Builder $query, string $provider, string $messageId): Builder
    {
        return $query->where('provider', $provider)
            ->where('provider_message_id', $messageId);
    }

    /**
     * Scope a query to safely filter historical communication logs for an individual subscriber.
     * Aligns perfectly with 'idx_temple_logs_subscriber_history' composite index.
     *
     * @param  string|null  $channel  Optional filter pipeline (e.g., 'email', 'sms')
     */
    public function scopeForSubscriberHistory(Builder $query, int $subscriberId, ?string $channel = null): Builder
    {
        return $query->where('subscriber_id', $subscriberId)
            ->when($channel, fn (Builder $q) => $q->where('channel', $channel))
            ->orderByDesc('id');
    }

    /**
     * Scope a query to gather real-time performance indicators for campaign metrics auditing.
     * Aligns perfectly with 'idx_temple_logs_campaign_metrics' composite index.
     *
     * @param  string|null  $status  Optional state partition (e.g., 'failed', 'delivered')
     */
    public function scopeForCampaignMetrics(Builder $query, int $campaignId, ?string $status = null): Builder
    {
        return $query->where('campaign_id', $campaignId)
            ->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    /* =======================================================
     | BUSINESS LIFECYCLE HANDLERS (Atomic Telemetry Updates)
     |=======================================================*/

    /**
     * Transition state to delivered based on successful gateway delivery handshakes.
     */
    public function markAsDelivered(): bool
    {
        return $this->forceFill([
            'status' => 'delivered',
            'delivered_at' => now(),
        ])->save();
    }

    /**
     * Ingest tracking telemetry to intercept and capture external provider fault reasons.
     *
     * @param  string  $error  Reason code or exception raw context trace string
     */
    public function markAsFailed(string $error): bool
    {
        return $this->forceFill([
            'status' => 'failed',
            'error_message' => substr($error, 0, 1000), // Protect database boundary allocations
        ])->save();
    }

    /**
     * Record end-user interaction (Open Tracking Pixel ingestion flow).
     */
    public function recordOpenTelemetry(): bool
    {
        // Guard against overwriting the original interaction timestamp on duplicate actions
        if ($this->opened_at !== null) {
            return false;
        }

        return $this->forceFill([
            'status' => 'opened',
            'opened_at' => now(),
        ])->save();
    }

    /**
     * Record destination anchor URL redirect navigation tracking.
     */
    public function recordClickTelemetry(): bool
    {
        return $this->forceFill([
            'clicked_at' => now(),
        ])->save();
    }
}

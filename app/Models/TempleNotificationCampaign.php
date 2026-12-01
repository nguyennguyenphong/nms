<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\TempleNotificationCampaignFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Class TempleNotificationCampaign
 *
 * @property int $id
 * @property int $notification_category_id
 * @property int|null $template_id
 * @property string $code Unique code for the campaign
 * @property string|null $slug
 * @property string $title
 * @property string|null $description
 * @property string $channel
 * @property string $target_type
 * @property string $schedule_type
 * @property string $status
 * @property int $version
 * @property array|null $segment_filter JSON filters for target audience partitioning
 * @property int $recipient_count
 * @property int $sent_count
 * @property int $delivered_count
 * @property int $failed_count
 * @property int $opened_count
 * @property int $clicked_count
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property string|null $recurrence_pattern
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read TempleNotificationCategory|null $category
 * @property-read TempleNotificationTemplate|null $template
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleNotificationCampaign extends Model
{
    /** @use HasFactory<TempleNotificationCampaignFactory> */
    use HasFactory, SoftDeletes;

    public const TARGET_TYPES = [
        'none',
        'all_subscribers',
        'all_buddhists',
        'all_event_subscribers',
        'all_admins',
        'segment',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_notification_campaigns';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'notification_category_id',
        'template_id',
        'code',
        'slug',
        'title',
        'description',
        'channel',
        'target_type',
        'schedule_type',
        'status',
        'version',
        'segment_filter',
        'recipient_count',
        'sent_count',
        'delivered_count',
        'failed_count',
        'opened_count',
        'clicked_count',
        'scheduled_at',
        'recurrence_pattern',
        'sent_at',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notification_category_id' => 'integer',
            'template_id' => 'integer',
            'version' => 'integer',
            'segment_filter' => 'array',
            'recipient_count' => 'integer',
            'sent_count' => 'integer',
            'delivered_count' => 'integer',
            'failed_count' => 'integer',
            'opened_count' => 'integer',
            'clicked_count' => 'integer',
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the classification category for this campaign.
     *
     * @return BelongsTo<TempleNotificationCategory, TempleNotificationCampaign>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TempleNotificationCategory::class, 'notification_category_id', 'id');
    }

    /**
     * Get the template blueprint used by this campaign.
     *
     * @return BelongsTo<TempleNotificationTemplate, TempleNotificationCampaign>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(TempleNotificationTemplate::class, 'template_id', 'id')->withTrashed();
    }

    /**
     * Get the administrator who created this campaign record.
     *
     * @return BelongsTo<User, TempleNotificationCampaign>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the administrator who last updated this campaign record.
     *
     * @return BelongsTo<User, TempleNotificationCampaign>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Worker Triggers)
     |=======================================================*/

    /**
     * Scope a query to fetch pending campaigns scheduled for dispatch.
     */
    public function scopePendingCronTrigger(Builder $query): Builder
    {
        return $query->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at', 'asc');
    }

    /**
     * Scope a query to fetch active recurring campaigns.
     */
    public function scopeRecurringActive(Builder $query): Builder
    {
        return $query->where('schedule_type', 'recurring')
            ->whereNotNull('recurrence_pattern')
            ->where('status', 'scheduled');
    }

    /**
     * Scope a query to target processing or sending campaign instances.
     */
    public function scopeProcessing(Builder $query): Builder
    {
        return $query->whereIn('status', ['processing', 'sending']);
    }

    /* =======================================================
     | BUSINESS DOMAIN LOGIC & METRIC TRACKING
     |=======================================================*/

    /**
     * Check if a scheduled campaign is due for dispatch.
     */
    public function isScheduledDue(?Carbon $now = null): bool
    {
        if ($this->schedule_type !== 'scheduled' || $this->status !== 'scheduled' || $this->scheduled_at === null) {
            return false;
        }

        $currentTime = $now ?? now();

        return $this->scheduled_at->lessThanOrEqualTo($currentTime);
    }

    /**
     * Check if a recurring campaign is due for dispatch on the given date (default today).
     * Parses recurrence_pattern formatted as comma-separated days of month (e.g. "1,15,30").
     */
    public function isRecurringDueToday(?Carbon $now = null): bool
    {
        if ($this->schedule_type !== 'recurring' || $this->status !== 'scheduled' || empty($this->recurrence_pattern)) {
            return false;
        }

        $currentTime = $now ?? now();

        // Prevent double dispatch on the same day
        if ($this->sent_at !== null && $this->sent_at->isSameDay($currentTime)) {
            return false;
        }

        $days = array_filter(array_map('intval', explode(',', $this->recurrence_pattern)), fn ($day) => $day >= 1 && $day <= 31);
        $currentDayOfMonth = (int) $currentTime->format('j');

        return in_array($currentDayOfMonth, $days, true);
    }

    /**
     * Check if the current campaign state allows editing.
     */
    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'scheduled']);
    }

    /**
     * Calculate the real-time click-through rate (CTR) percentage.
     */
    public function getClickThroughRate(): float
    {
        if ($this->delivered_count === 0) {
            return 0.0;
        }

        return round(($this->clicked_count / $this->delivered_count) * 100, 2);
    }

    /**
     * Boot hooks for code and unique slug generation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = generate_unique_slug($model, $model->title);
            } elseif (! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->title);
            }
        });
    }
}

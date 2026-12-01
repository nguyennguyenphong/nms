<?php

namespace App\Models;

use Database\Factories\TempleRetreatFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleRetreat
 *
 * @property int $id
 * @property int $retreat_category_id
 * @property string $code Unique code for the retreat
 * @property string $retreat_name
 * @property string $slug
 * @property string|null $description
 * @property string $content
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property int $max_participants
 * @property int $current_participants
 * @property string|null $thumbnail
 * @property string|null $banner
 * @property string|null $avatar
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleEventCategory $category
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleRetreat extends Model
{
    /** @use HasFactory<TempleRetreatFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'retreats';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'retreat_category_id',
        'code',
        'retreat_name',
        'slug',
        'description',
        'content',
        'start_time',
        'end_time',
        'max_participants',
        'current_participants',
        'fee_amount',
        'status',
        'version',
        'thumbnail',
        'banner',
        'avatar',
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
            'retreat_category_id' => 'integer',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'max_participants' => 'integer',
            'current_participants' => 'integer',
            'fee_amount' => 'float',
            'version' => 'integer',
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
     * Get the category (from temple_event_categories) that this temple retreat belongs to.
     *
     * @return BelongsTo<TempleEventCategory, TempleRetreat>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(RetreatCategory::class, 'retreat_category_id', 'id');
    }

    /**
     * Get the user who created this retreat record.
     *
     * @return BelongsTo<User, TempleRetreat>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this temple retreat record.
     *
     * @return BelongsTo<User, TempleRetreat>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Schedulers)
     |=======================================================*/

    /**
     * Scope a query to filter upcoming retreats that haven't started yet.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_time', '>', now());
    }

    /**
     * Scope a query to filter currently active/ongoing temple retreats.
     */
    public function scopeOngoing(Builder $query): Builder
    {
        $now = now();

        return $query->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now);
    }

    /**
     * Scope a query to filter temple retreats that still have available registration slots.
     */
    public function scopeHasAvailableSlots(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery) {
            $subQuery->where('max_participants', 0) // 0 means unlimited slots
                ->orWhereRaw('current_participants < max_participants');
        });
    }

    /* =======================================================
     | BUSINESS DOMAIN LOGIC (Concurrently Safe Actions)
     |=======================================================*/

    /**
     * Determine if the retreat is open and available for new participant registrations.
     */
    public function isAvailableForRegistration(): bool
    {
        if ($this->start_time->isPast()) {
            return false;
        }

        if ($this->max_participants > 0 && $this->current_participants >= $this->max_participants) {
            return false;
        }

        return true;
    }

    /**
     * Safely increment current participants using atomic database operations.
     * CRITICAL: Prevents race conditions during flash-registration spikes.
     */
    public function incrementParticipant(): bool
    {
        return $this->increment('current_participants', 1);
    }

    /**
     * Safely decrement current participants using atomic database operations.
     * Ensures counter never goes below zero.
     */
    public function decrementParticipant(): bool
    {
        if ($this->current_participants <= 0) {
            return false;
        }

        return $this->decrement('current_participants', 1);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->retreat_name)) {
                $model->slug = generate_unique_slug($model, $model->retreat_name);
            } elseif (! empty($model->slug)) {
                $model->slug = \Illuminate\Support\Str::slug($model->slug);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = \Illuminate\Support\Str::slug($model->slug);
            } elseif ($model->isDirty('retreat_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->retreat_name);
            }
        });
    }
}

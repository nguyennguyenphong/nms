<?php

namespace App\Models;

use Database\Factories\TempleEventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleEvent
 *
 * @property int $id
 * @property int $event_category_id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $content
 * @property string $event_type
 * @property string $location
 * @property float|null $map_latitude
 * @property float|null $map_longitude
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property int $requires_approval
 * @property int $view_count
 * @property int $version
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
class TempleEvent extends Model
{
    /** @use HasFactory<TempleEventFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_events';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_category_id',
        'title',
        'slug',
        'description',
        'content',
        'event_type',
        'status',
        'location',
        'map_latitude',
        'map_longitude',
        'start_date',
        'end_date',
        'requires_approval',
        'requires_registration',
        'max_participants',
        'current_participants',
        'contact_person',
        'contact_phone',
        'contact_email',
        'view_count',
        'thumbnail',
        'banner',
        'version',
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
            'event_category_id' => 'integer',
            'map_latitude' => 'float',
            'map_longitude' => 'float',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'requires_approval' => 'boolean',
            'requires_registration' => 'boolean',
            'max_participants' => 'integer',
            'current_participants' => 'integer',
            'view_count' => 'integer',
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
     * Get the category that this event belongs to.
     *
     * @return BelongsTo<TempleEventCategory, TempleEvent>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TempleEventCategory::class, 'event_category_id', 'id');
    }

    /**
     * Get the content setting of this event.
     *
     * @return MorphOne<ContentSetting, TempleEvent>
     */
    public function contentSetting(): MorphOne
    {
        return $this->morphOne(ContentSetting::class, 'content');
    }

    /**
     * Get all polymorphic tags associated with this event.
     *
     * @return MorphToMany<TempleTag, TempleEvent>
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(TempleTag::class, 'taggable', 'taggables', 'taggable_id', 'tag_id')
            ->withTimestamps();
    }

    /**
     * Get the user who created this event.
     *
     * @return BelongsTo<User, TempleEvent>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this event.
     *
     * @return BelongsTo<User, TempleEvent>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Alignment & Performance)
     |=======================================================*/

    /**
     * Scope a query to filter active events within a specific category.
     * Aligns perfectly with 'idx_temple_events_category_filter' composite index.
     *
     * @param  string  $status  Default is 'published'
     */
    public function scopeByCategoryFilter(Builder $query, int $categoryId, string $status = 'published'): Builder
    {
        return $query->where('event_category_id', $categoryId)
            ->where('status', $status);
    }

    /**
     * Scope a query to retrieve upcoming events (not yet started).
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>', now());
    }

    /**
     * Scope a query to retrieve currently ongoing events.
     */
    public function scopeOngoing(Builder $query): Builder
    {
        $now = now();

        return $query->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now);
    }

    /* =======================================================
     | UTILITIES / DOMAIN LOGIC
     |=======================================================*/

    /**
     * Atomically increment the view count of this event.
     * Prevents race conditions compared to standard property incrementation.
     */
    public function incrementViews(): bool
    {
        if ($this->timestamps) {
            return (bool) $this->increment('view_count', 1);
        }

        return (bool) $this->quietly(function () {
            return $this->increment('view_count', 1);
        });
    }

    /**
     * Model boot lifecycle hooks for automated attributes.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {

            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = generateSlug($model, $model->title);
            } elseif (! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            } elseif ($model->isDirty('title') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generateSlug($model, $model->title);
            }
        });
    }
}

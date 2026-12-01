<?php

namespace App\Models;

use Database\Factories\TempleEventCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class TempleEventCategory
 *
 * @property int $id
 * @property string $code Unique code for the event category
 * @property string|null $slug
 * @property string $event_category_name
 * @property string|null $description
 * @property bool $is_active
 * @property int $display_order
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleEventCategory extends Model
{
    /** @use HasFactory<TempleEventCategoryFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_event_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'slug',
        'event_category_name',
        'is_active',
        'display_order',
        'version',
        'description',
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
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'description' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get all events associated with this event category.
     *
     * @return HasMany<TempleEvent, TempleEventCategory>
     */
    public function events(): HasMany
    {
        return $this->hasMany(TempleEvent::class, 'event_category_id', 'id');
    }

    /**
     * Get the user who created this event category record.
     *
     * @return BelongsTo<User, TempleEventCategory>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this event category record.
     *
     * @return BelongsTo<User, TempleEventCategory>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization & Index Alignment)
     |=======================================================*/

    /**
     * Scope a query to only include active event categories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Model boot lifecycle hooks for automated attributes.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->event_category_name)) {
                $model->slug = generate_unique_slug($model, $model->event_category_name);
            } elseif (! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('event_category_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->event_category_name);
            }
        });
    }
}

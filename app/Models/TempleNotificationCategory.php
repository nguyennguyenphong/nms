<?php

namespace App\Models;

use Database\Factories\TempleNotificationCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class TempleNotificationCategory
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $code Unique code for the notification category, used for internal reference
 * @property string $notification_category_name
 * @property string|null $slug
 * @property string|null $icon
 * @property string|null $description
 * @property int $display_order
 * @property int $version
 * @property bool $is_active
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read self|null $parent
 * @property-read Collection<int, self> $children
 * @property-read Collection<int, TempleNotificationCampaign> $campaigns
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleNotificationCategory extends Model
{
    /** @use HasFactory<TempleNotificationCategoryFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_notification_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'parent_id',
        'notification_category_name',
        'slug',
        'icon',
        'description',
        'display_order',
        'version',
        'is_active',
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
            'parent_id' => 'integer',
            'display_order' => 'integer',
            'version' => 'integer',
            'is_active' => 'integer',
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
     * Get the parent category.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    /**
     * Get the child categories.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    /**
     * Get the notification campaigns under this category.
     */
    public function campaigns(): HasMany
    {
        return $this->hasMany(TempleNotificationCampaign::class, 'notification_category_id', 'id');
    }

    /**
     * Get the user who created this category record.
     *
     * @return BelongsTo<User, TempleNotificationCategory>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this category record.
     *
     * @return BelongsTo<User, TempleNotificationCategory>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization & Index Alignment)
     |=======================================================*/

    /**
     * Scope a query to only include active notification categories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Model boot callbacks for external code and unique slug generation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->notification_category_name)) {
                $model->slug = generate_unique_slug($model, $model->notification_category_name);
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
            } elseif ($model->isDirty('notification_category_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->notification_category_name);
            }
        });
    }
}

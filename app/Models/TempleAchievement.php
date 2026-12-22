<?php

namespace App\Models;

use Database\Factories\TempleAchievementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleAchievement
 *
 * @property int $id
 * @property int $id Primary key for the achievement
 * @property string $achievement_name
 * @property string|null $achievement_image
 * @property string|null $achievement_icon
 * @property string $achievement_icon_color
 * @property bool $is_active
 * @property int $display_order
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleAchievement extends Model
{
    /** @use HasFactory<TempleAchievementFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_achievements';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'achievement_name',
        'achievement_image',
        'achievement_icon',
        'achievement_icon_color',
        'is_active',
        'display_order',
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
     * Get the user who registered this achievement.
     *
     * @return BelongsTo<User, TempleAchievement>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this achievement.
     *
     * @return BelongsTo<User, TempleAchievement>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization & Index Alignment)
     |=======================================================*/

    /**
     * Scope a query to only include active achievements.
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

        static::creating(function (Model $model): void {
            /** @var TempleAchievement $model */
            if (empty($model->slug) && ! empty($model->achievement_name)) {
                $model->slug = generateSlug($model, $model->achievement_name);
            } elseif (! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            }
        });

        static::updating(function (Model $model): void {
            /** @var TempleAchievement $model */
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            } elseif ($model->isDirty('achievement_name') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generateSlug($model, $model->achievement_name);
            }
        });
    }
}

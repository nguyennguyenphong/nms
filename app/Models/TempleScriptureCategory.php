<?php

namespace App\Models;

use Database\Factories\TempleScriptureCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class TempleScriptureCategory
 *
 * @property int $id
 * @property string $code Unique code for the scripture category, used for internal reference
 * @property string $scripture_category_name
 * @property string $slug
 * @property string|null $description
 * @property int $display_order
 * @property bool $is_active
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleScriptureCategory extends Model
{
    /** @use HasFactory<TempleScriptureCategoryFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_scripture_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'parent_id',
        'scripture_category_name',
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
            'is_active' => 'boolean',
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
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    /**
     * Get the scriptures under this category.
     */
    public function scriptures()
    {
        return $this->hasMany(TempleScripture::class, 'category_id', 'id');
    }

    /**
     * Get the user who created this scripture category record.
     *
     * @return BelongsTo<User, TempleScriptureCategory>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this scripture category record.
     *
     * @return BelongsTo<User, TempleScriptureCategory>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization & Index Alignment)
     |=======================================================*/

    /**
     * Scope a query to only include active scripture categories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->scripture_category_name)) {
                $model->slug = generate_unique_slug($model, $model->scripture_category_name);
            } elseif (! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('scripture_category_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->scripture_category_name);
            }
        });
    }
}

<?php

namespace App\Models;

use Database\Factories\TempleGalleryCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleGalleryCategory
 *
 * @property int $id
 * @property string $code Unique code for the gallery category
 * @property int|null $parent_id Self-referencing parent category (max depth 3)
 * @property string $gallery_category_name
 * @property string $slug
 * @property string|null $description
 * @property string|null $cover_image
 * @property int $display_order
 * @property bool $is_active
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read TempleGalleryCategory|null $parent
 * @property-read Collection<int, TempleGalleryCategory> $children
 * @property-read Collection<int, TempleGallery> $galleries
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleGalleryCategory extends Model
{
    /** @use HasFactory<TempleGalleryCategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'temple_gallery_categories';

    protected $fillable = [
        'code',
        'parent_id',
        'gallery_category_name',
        'slug',
        'description',
        'cover_image',
        'display_order',
        'is_active',
        'version',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'display_order' => 'integer',
            'is_active' => 'boolean',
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('display_order', 'asc');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(TempleGallery::class, 'gallery_category_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES
     |=======================================================*/

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /* =======================================================
     | LIFECYCLE BOOT
     |=======================================================*/

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->gallery_category_name)) {
                $model->slug = generate_unique_slug($model, $model->gallery_category_name);
            } elseif (! empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->slug);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->slug);
            } elseif ($model->isDirty('gallery_category_name') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generate_unique_slug($model, $model->gallery_category_name);
            }
        });
    }

    /**
     * Determine category hierarchy depth level (1, 2, or 3).
     */
    public function getDepthLevel(): int
    {
        if (empty($this->parent_id)) {
            return 1;
        }

        $parent = $this->relationLoaded('parent') ? $this->parent : self::find($this->parent_id);
        if (! $parent || empty($parent->parent_id)) {
            return 2;
        }

        return 3;
    }
}

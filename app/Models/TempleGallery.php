<?php

namespace App\Models;

use Database\Factories\TempleGalleryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleGallery
 *
 * @property int $id
 * @property string $code Unique code for the gallery album
 * @property int $gallery_category_id ID of the parent gallery category
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string|null $content
 * @property string|null $thumbnail
 * @property string|null $banner
 * @property Carbon|null $event_date
 * @property string|null $location
 * @property string|null $photographer
 * @property string $status 'draft', 'published', 'archived'
 * @property bool $is_featured
 * @property int $display_order
 * @property int $view_count
 * @property int $like_count
 * @property int $share_count
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read TempleGalleryCategory|null $category
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleGallery extends Model
{
    /** @use HasFactory<TempleGalleryFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'temple_galleries';

    protected $fillable = [
        'code',
        'gallery_category_id',
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'banner',
        'event_date',
        'location',
        'photographer',
        'status',
        'is_featured',
        'display_order',
        'view_count',
        'like_count',
        'share_count',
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
            'gallery_category_id' => 'integer',
            'event_date' => 'date',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
            'view_count' => 'integer',
            'like_count' => 'integer',
            'share_count' => 'integer',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(TempleGalleryCategory::class, 'gallery_category_id', 'id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TempleGalleryItem::class, 'gallery_id', 'id')->orderBy('display_order', 'asc');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(TempleGalleryItem::class, 'gallery_id', 'id')->where('media_type', 'image')->orderBy('display_order', 'asc');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(TempleGalleryItem::class, 'gallery_id', 'id')->where('media_type', 'video')->orderBy('display_order', 'asc');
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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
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

            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = generate_unique_slug($model, $model->title);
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
            } elseif ($model->isDirty('title') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generate_unique_slug($model, $model->title);
            }
        });
    }
}

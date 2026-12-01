<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleGalleryItem
 *
 * @property int $id
 * @property string $code
 * @property int $gallery_id
 * @property string|null $slug
 * @property string|null $title
 * @property string|null $description
 * @property string $media_type 'image' or 'video'
 * @property string $file_path
 * @property int|null $file_size
 * @property bool $is_active
 * @property int $display_order
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read TempleGallery|null $gallery
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleGalleryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_gallery_items';

    protected $fillable = [
        'code',
        'gallery_id',
        'slug',
        'title',
        'description',
        'media_type',
        'file_path',
        'file_size',
        'is_active',
        'display_order',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery_id' => 'integer',
            'file_size' => 'integer',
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

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(TempleGallery::class, 'gallery_id', 'id');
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
        return $query->where('is_active', true);
    }

    public function scopePhotos(Builder $query): Builder
    {
        return $query->where('media_type', 'image');
    }

    public function scopeVideos(Builder $query): Builder
    {
        return $query->where('media_type', 'video');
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
        });
    }
}

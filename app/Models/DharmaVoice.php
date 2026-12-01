<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class DharmaVoice
 *
 * @property int $id
 * @property string $code
 * @property int $category_id
 * @property int|null $monastic_id
 * @property string $title
 * @property string|null $slug
 * @property string|null $description
 * @property string|null $content
 * @property string $type
 * @property string $media_url
 * @property int|null $duration
 * @property int $view_count
 * @property bool $is_featured
 * @property string $status
 * @property string|null $thumbnail
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read DharmaVoiceCategory $category
 * @property-read Monastic|null $monastic
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class DharmaVoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_dharma_voices';

    protected $fillable = [
        'code',
        'category_id',
        'monastic_id',
        'monastic_name',
        'title',
        'slug',
        'description',
        'content',
        'type',
        'media_url',
        'duration',
        'view_count',
        'is_featured',
        'status',
        'thumbnail',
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
            'category_id' => 'integer',
            'monastic_id' => 'integer',
            'duration' => 'integer',
            'view_count' => 'integer',
            'is_featured' => 'boolean',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DharmaVoiceCategory::class, 'category_id', 'id');
    }

    public function monastic(): BelongsTo
    {
        return $this->belongsTo(Monastic::class, 'monastic_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategoryFilter(Builder $query, int $categoryId, string $status = 'published'): Builder
    {
        return $query->where('category_id', $categoryId)
            ->where('status', $status);
    }

    public function incrementViews(): bool
    {
        if ($this->timestamps) {
            return (bool) $this->increment('view_count', 1);
        }

        return (bool) $this->quietly(function () {
            return $this->increment('view_count', 1);
        });
    }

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

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('title') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generate_unique_slug($model, $model->title);
            }
        });
    }
}

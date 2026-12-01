<?php

namespace App\Models;

use Database\Factories\TempleScriptureFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class TempleScripture
 *
 * @property int $id
 * @property int|null $category_id
 * @property string $code Unique code for the scripture, used for permission checks
 * @property string $title
 * @property string $slug
 * @property string $author
 * @property string|null $translator
 * @property string $summary
 * @property string $content
 * @property string|null $pdf_url
 * @property int|null $pdf_file_size
 * @property int|null $pdf_page_count
 * @property string|null $epub_url
 * @property string|null $cover_image
 * @property int $download_count
 * @property int $view_count
 * @property bool $is_featured
 * @property bool $is_public
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleScriptureCategory|null $category
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleScripture extends Model
{
    /** @use HasFactory<TempleScriptureFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_scriptures';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'title',
        'slug',
        'author',
        'translator',
        'summary',
        'content',
        'pdf_url',
        'pdf_file_size',
        'pdf_page_count',
        'epub_url',
        'cover_image',
        'download_count',
        'view_count',
        'is_featured',
        'is_public',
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
            'category_id' => 'integer',
            'pdf_file_size' => 'integer',
            'pdf_page_count' => 'integer',
            'download_count' => 'integer',
            'view_count' => 'integer',
            'is_featured' => 'boolean',
            'is_public' => 'boolean',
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
     * Get the category associated with this scripture.
     * Safe fallback enabled via onDelete('set null') in database schema.
     *
     * @return BelongsTo<TempleScriptureCategory, TempleScripture>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TempleScriptureCategory::class, 'category_id', 'id');
    }

    /**
     * Get the user who created this scripture record.
     *
     * @return BelongsTo<User, TempleScripture>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this scripture record.
     *
     * @return BelongsTo<User, TempleScripture>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Client Feeds)
     |=======================================================*/

    /**
     * Scope a query to fetch public scriptures filtered within a specific category.
     * Aligns perfectly with 'idx_temple_scriptures_category_feeds' composite index.
     */
    public function scopeCategoryLibraryFeed(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId)
            ->where('is_public', true)
            ->orderByDesc('id');
    }

    /**
     * Scope a query to filter only featured scriptures.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /* =======================================================
     | CONCURRENT-SAFE COUNTERS (Atomic Utilities)
     |=======================================================*/

    /**
     * Atomically increment the view counter without mutating system timestamps.
     * Prevents overlapping write race conditions in heavy load traffic.
     */
    public function incrementViews(): bool
    {
        return $this->withoutTimestamps(fn () => $this->increment('view_count', 1));
    }

    /**
     * Atomically increment the download counter without mutating system timestamps.
     * Prevents overlapping write race conditions during mass file delivery downloads.
     */
    public function incrementDownloads(): bool
    {
        return $this->withoutTimestamps(fn () => $this->increment('download_count', 1));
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
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->title);
            }
        });
    }
}

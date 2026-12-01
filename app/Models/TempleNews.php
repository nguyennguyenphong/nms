<?php

namespace App\Models;

use Database\Factories\TempleNewsFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class TempleNews
 *
 * @property int $id
 * @property int|null $category_id
 * @property int $author_id
 * @property string $code Unique code for the news item
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property string $content
 * @property string|null $video_url
 * @property int $priority_level 0: Normal, 1: High
 * @property int $view_count
 * @property int $share_count
 * @property int $comment_count
 * @property Carbon|null $published_at
 * @property string|null $thumbnail
 * @property string|null $banner
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleNewsCategory|null $category
 * @property-read User $author
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleNews extends Model
{
    /** @use HasFactory<TempleNewsFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_news';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'author_id',
        'code',
        'title',
        'slug',
        'summary',
        'content',
        'video_url',
        'priority_level',
        'view_count',
        'share_count',
        'comment_count',
        'like_count',
        'status',
        'published_at',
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
            'category_id' => 'integer',
            'author_id' => 'integer',
            'priority_level' => 'integer',
            'view_count' => 'integer',
            'share_count' => 'integer',
            'comment_count' => 'integer',
            'like_count' => 'integer',
            'version' => 'integer',
            'published_at' => 'datetime',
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
     * Get the category associated with the news item.
     * Supports nullable status (onDelete set null).
     *
     * @return BelongsTo<TempleNewsCategory, TempleNews>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TempleNewsCategory::class, 'category_id', 'id');
    }

    /**
     * Get the content setting of this news item.
     *
     * @return MorphOne<ContentSetting, TempleNews>
     */
    public function contentSetting(): MorphOne
    {
        return $this->morphOne(ContentSetting::class, 'content');
    }

    /**
     * Get the official author/writer of the news item.
     *
     * @return BelongsTo<User, TempleNews>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    /**
     * Get the user who registered this news item into the system.
     *
     * @return BelongsTo<User, TempleNews>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this news item.
     *
     * @return BelongsTo<User, TempleNews>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & News Feeds)
     |=======================================================*/

    /**
     * Scope a query to fetch a published news feed filtered within a specific category.
     * Aligns perfectly with 'idx_temple_news_category_feeds' composite index.
     */
    public function scopeCategoryFeed(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /**
     * Scope a query to filter only draft or scheduled items that are not live yet.
     */
    public function scopeIsLive(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /* =======================================================
     | ATOMIC COUNTER UTILITIES (Race-Condition Free)
     |=======================================================*/

    /**
     * Atomically increment the view count without modifying 'updated_at'.
     */
    public function incrementViews(): bool
    {
        return $this->withoutTimestamps(fn () => $this->increment('view_count', 1));
    }

    /**
     * Atomically increment the share count without modifying 'updated_at'.
     */
    public function incrementShares(): bool
    {
        return $this->withoutTimestamps(fn () => $this->increment('share_count', 1));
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

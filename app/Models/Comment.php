<?php

namespace App\Models;

use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class Comment
 *
 * @property int $id
 * @property string $code Unique code for the comment, e.g., UUID or custom identifier
 * @property string $commentable_type Type of the model that can have comments
 * @property int $commentable_id ID of the model that can have comments
 * @property int $user_id
 * @property int|null $parent_id
 * @property string $content
 * @property bool $is_approved
 * @property int|null $approved_by
 * @property Carbon|null $approved_at
 * @property bool $is_pinned
 * @property bool $is_spam
 * @property string|null $spam_reason
 * @property int $like_count
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read Model|null $commentable
 * @property-read User $user
 * @property-read Comment|null $parent
 * @property-read Collection<int, Comment> $replies
 * @property-read User|null $approver
 * @property-read User $creator
 * @property-read User $updater
 */
class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'comments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'commentable_type',
        'commentable_id',
        'user_id',
        'parent_id',
        'content',
        'is_approved',
        'approved_by',
        'approved_at',
        'is_pinned',
        'is_spam',
        'spam_reason',
        'like_count',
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
            'commentable_id' => 'integer',
            'user_id' => 'integer',
            'parent_id' => 'integer',
            'is_approved' => 'boolean',
            'approved_by' => 'integer',
            'approved_at' => 'datetime',
            'is_pinned' => 'boolean',
            'is_spam' => 'boolean',
            'like_count' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | POLYMORPHIC RELATION
     |=======================================================*/

    /**
     * Get the owning commentable model (TempleNews, TempleEvent, TempleScripture, etc.).
     *
     * @return MorphTo<Model, Comment>
     */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    /* =======================================================
     | RELATIONSHIPS (Self-Referencing & Standard)
     |=======================================================*/

    /**
     * Get the author of the comment.
     *
     * @return BelongsTo<User, Comment>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the parent comment of this reply.
     *
     * @return BelongsTo<Comment, Comment>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id', 'id');
    }

    /**
     * Get all direct replies (children) linked to this comment.
     *
     * @return HasMany<Comment, Comment>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id', 'id');
    }

    /**
     * Get the administrator who approved this comment.
     *
     * @return BelongsTo<User, Comment>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * Get the user who created this comment record.
     *
     * @return BelongsTo<User, Comment>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this comment record.
     *
     * @return BelongsTo<User, Comment>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Threaded Tree Feeds)
     |=======================================================*/

    /**
     * Scope a query to fetch top-level (root) approved comments for a specific entity.
     * Aligns perfectly with the composite index 'idx_comments_poly_tree'.
     *
     * @param  Model  $model  Any polymorphic eloquent model instance
     */
    public function scopeRootFeedFor(Builder $query, Model $model): Builder
    {
        return $query->where('commentable_type', $model->getMorphClass())
            ->where('commentable_id', $model->getKey())
            ->where('is_approved', true)
            ->whereNull('parent_id')
            ->orderByDesc('is_pinned')
            ->orderByDesc('id');
    }

    /**
     * Scope a query to fetch all approved nested replies for a specific parent comment.
     * Optimized using execution filters in the composite index.
     */
    public function scopeRepliesFor(Builder $query, int $parentId): Builder
    {
        return $query->where('parent_id', $parentId)
            ->where('is_approved', true)
            ->orderBy('id', 'asc');
    }

    /**
     * Scope a query to target pending moderation queues.
     */
    public function scopePendingModeration(Builder $query): Builder
    {
        return $query->where('is_approved', false)
            ->where('is_spam', false);
    }

    /* =======================================================
     | ATOMIC OPERATIONS & UTILITIES
     |=======================================================*/

    /**
     * Atomically increment the like counter without touching system timestamps.
     */
    public function incrementLikes(): bool
    {
        return $this->withoutTimestamps(fn () => $this->increment('like_count', 1));
    }

    /**
     * Atomically decrement the like counter safely without touching system timestamps.
     */
    public function decrementLikes(): bool
    {
        if ($this->like_count <= 0) {
            return false;
        }

        return $this->withoutTimestamps(fn () => $this->decrement('like_count', 1));
    }
}

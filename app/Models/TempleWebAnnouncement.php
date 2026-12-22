<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempleWebAnnouncement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_web_announcements';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'announcement_type',
        'display_channel',
        'audience_type',
        'target_role_ids',
        'target_user_ids',
        'action_url',
        'deep_link',
        'payload',
        'priority',
        'is_pinned',
        'auto_dispatch',
        'dispatched_at',
        'view_count',
        'status',
        'publish_start',
        'publish_end',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'target_role_ids' => 'array',
            'target_user_ids' => 'array',
            'payload' => 'array',
            'is_pinned' => 'boolean',
            'auto_dispatch' => 'boolean',
            'view_count' => 'integer',
            'dispatched_at' => 'datetime',
            'publish_start' => 'datetime',
            'publish_end' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<TempleWebAnnouncement>  $query
     * @return Builder<TempleWebAnnouncement>
     */
    public function scopeCurrentlyPublished(Builder $query): Builder
    {
        $now = now();

        return $query->where('status', 'published')
            ->where(static function (Builder $q) use ($now): void {
                $q->whereNull('publish_start')->orWhere('publish_start', '<=', $now);
            })
            ->where(static function (Builder $q) use ($now): void {
                $q->whereNull('publish_end')->orWhere('publish_end', '>=', $now);
            });
    }

    /**
     * @return HasMany<TempleWebAnnouncementRecipient, TempleWebAnnouncement>
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(TempleWebAnnouncementRecipient::class, 'announcement_id', 'id');
    }

    /**
     * @return BelongsTo<User, TempleWebAnnouncement>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, TempleWebAnnouncement>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
